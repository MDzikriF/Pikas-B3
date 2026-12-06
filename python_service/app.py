import io
import os
import tempfile
import threading
import time
import warnings
from collections import OrderedDict
from contextlib import asynccontextmanager
from typing import Optional

# Ensure Ultralytics writes config to a writable directory (important for Docker / HF Spaces)
os.environ.setdefault("YOLO_CONFIG_DIR", os.path.join(tempfile.gettempdir(), "ultralytics"))
os.makedirs(os.environ["YOLO_CONFIG_DIR"], exist_ok=True)

import cv2
import joblib
import numpy as np
import timm
import torch
import torch.nn as nn
import torchvision.transforms.functional as TF
import uvicorn
from fastapi import FastAPI, File, Form, HTTPException, Request, UploadFile
from fastapi.middleware.cors import CORSMiddleware
from PIL import Image, ImageOps
from sklearn.exceptions import InconsistentVersionWarning
from torchvision.models.detection.anchor_utils import DefaultBoxGenerator
from torchvision.models.detection.ssd import SSD
from ultralytics import YOLO

from fitur import features_from_bgr

warnings.filterwarnings("ignore", category=InconsistentVersionWarning)

# --- Konfigurasi Path & Parameter Model ---
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODELS_DIR = os.path.join(BASE_DIR, "models")

YOLO11_PATH = os.path.join(MODELS_DIR, "yolo11n_best.pt")
SSD_PATH = os.path.join(MODELS_DIR, "best_waste_ssd.pt")
HYBRID_JOBLIB_PATH = os.path.join(MODELS_DIR, "model_hybrid_b3.joblib")

YOLO_CONF_THRESHOLD = 0.25
YOLO_FAST_CONF_THRESHOLD = 0.16
SSD_IMG_SIZE = 320
SSD_CONF_THRESHOLD = 0.35
SSD_FAST_CONF_THRESHOLD = 0.30
SSD_ID2NAME = {0: "no-detection", 1: "B3", 2: "Non-B3"}

WBF_IOU_THRESHOLD = 0.45
FINAL_NMS_IOU_THRESHOLD = 0.55

# Bobot Weighted Voting untuk mode hybrid (prioritaskan akurasi detektor objek + dukungan verifier RF)
WEIGHT_YOLO = 0.50
WEIGHT_SSD = 0.25
WEIGHT_RF = 0.25

DEVICE = torch.device("cuda" if torch.cuda.is_available() else "cpu")

_model_lock = threading.Lock()
_warmed_up = False
model_yolo = None
model_ssd = None
ssd_class_names = ["B3", "Non-B3"]
model_hybrid = None
hybrid_classes = ["B3", "Non-B3"]


class SSDMobileNetV4Backbone(nn.Module):
    """Backbone MobileNetV4-Conv-Medium (timm) + extra layers untuk torchvision SSD 320x320."""

    def __init__(self, backbone_name: str = "mobilenetv4_conv_medium", pretrained: bool = False):
        super().__init__()
        self.body = timm.create_model(
            backbone_name,
            pretrained=pretrained,
            features_only=True,
            out_indices=(-2, -1),
        )
        self.extras = nn.ModuleList([
            nn.Sequential(
                nn.Conv2d(960, 256, kernel_size=1, bias=False),
                nn.BatchNorm2d(256),
                nn.ReLU(inplace=True),
                nn.Conv2d(256, 512, kernel_size=3, stride=2, padding=1, bias=False),
                nn.BatchNorm2d(512),
                nn.ReLU(inplace=True),
            ),
            nn.Sequential(
                nn.Conv2d(512, 128, kernel_size=1, bias=False),
                nn.BatchNorm2d(128),
                nn.ReLU(inplace=True),
                nn.Conv2d(128, 256, kernel_size=3, stride=2, padding=1, bias=False),
                nn.BatchNorm2d(256),
                nn.ReLU(inplace=True),
            ),
            nn.Sequential(
                nn.Conv2d(256, 128, kernel_size=1, bias=False),
                nn.BatchNorm2d(128),
                nn.ReLU(inplace=True),
                nn.Conv2d(128, 256, kernel_size=3, stride=1, padding=0, bias=False),
                nn.BatchNorm2d(256),
                nn.ReLU(inplace=True),
            ),
            nn.Sequential(
                nn.Conv2d(256, 64, kernel_size=1, bias=False),
                nn.BatchNorm2d(64),
                nn.ReLU(inplace=True),
                nn.Conv2d(64, 128, kernel_size=1, bias=False),
                nn.BatchNorm2d(128),
                nn.ReLU(inplace=True),
            ),
        ])
        self.out_channels = [160, 960, 512, 256, 256, 128]

    def forward(self, x: torch.Tensor) -> OrderedDict:
        f0, f1 = self.body(x)
        features = [f0, f1]
        cur = f1
        for layer in self.extras:
            cur = layer(cur)
            features.append(cur)
        return OrderedDict((str(i), feat) for i, feat in enumerate(features))


def _create_ssd_mobilenetv4(ckpt_path: str) -> tuple[SSD, list[str]]:
    """Bangun model SSD-MobileNetV4 dan muat state_dict dari checkpoint .pt."""
    ckpt = torch.load(ckpt_path, map_location=DEVICE, weights_only=False)
    img_size = int(ckpt.get("img_size", SSD_IMG_SIZE))
    num_classes = int(ckpt.get("num_classes", 3))
    backbone_name = ckpt.get("backbone", "mobilenetv4_conv_medium")
    raw_class_names = ckpt.get("class_names", ["B3", "non-B3"])

    backbone = SSDMobileNetV4Backbone(backbone_name=backbone_name, pretrained=False)
    anchor_generator = DefaultBoxGenerator(
        aspect_ratios=[[2], [2, 3], [2, 3], [2, 3], [2], [2]],
        scales=[0.07, 0.15, 0.33, 0.51, 0.69, 0.87, 1.05],
    )
    ssd = SSD(
        backbone=backbone,
        anchor_generator=anchor_generator,
        size=(img_size, img_size),
        num_classes=num_classes,
        score_thresh=0.05,
        nms_thresh=0.45,
        detections_per_img=50,
        topk_candidates=200,
    )
    ssd.load_state_dict(ckpt["state_dict"], strict=True)
    ssd.to(DEVICE)
    ssd.eval()

    normalized_names = [_normalize_category(c) for c in raw_class_names]
    return ssd, normalized_names


def _normalize_category(raw_label: str) -> str:
    """Standarkan nama kelas menjadi tepat 'B3' atau 'Non-B3' sesuai skema Laravel."""
    low = str(raw_label).strip().lower()
    if low == "b3" or low == "sampah b3":
        return "B3"
    return "Non-B3"


def _format_display_label(category: str) -> str:
    return "Sampah B3" if category == "B3" else "Sampah Biasa"


def _warmup_models():
    """Jalankan 1x dummy inference agar frame pertama tidak lambat karena JIT/init."""
    global _warmed_up
    if _warmed_up:
        return
    try:
        dummy_rgb = np.zeros((360, 640, 3), dtype=np.uint8)
        dummy_pil = Image.fromarray(dummy_rgb)
        _run_yolo11(dummy_rgb, 640, 360, conf_thresh=YOLO_FAST_CONF_THRESHOLD)
        _run_ssd_mobilenetv4(dummy_pil, 640, 360, conf_thresh=SSD_CONF_THRESHOLD)
        _classify_crop_hybrid(np.zeros((64, 64, 3), dtype=np.uint8))
        _warmed_up = True
    except Exception:
        pass


def get_models():
    """Muat ketiga model AI secara aman (singleton thread-safe)."""
    global model_yolo, model_ssd, ssd_class_names, model_hybrid, hybrid_classes

    if model_yolo is not None and model_ssd is not None and model_hybrid is not None:
        return model_yolo, model_ssd, model_hybrid

    with _model_lock:
        try:
            if model_yolo is None:
                if not os.path.exists(YOLO11_PATH):
                    raise FileNotFoundError(f"Model YOLO11 tidak ditemukan: {YOLO11_PATH}")
                model_yolo = YOLO(YOLO11_PATH)

            if model_ssd is None:
                if not os.path.exists(SSD_PATH):
                    raise FileNotFoundError(f"Model SSD-MobileNetV4 tidak ditemukan: {SSD_PATH}")
                model_ssd, ssd_class_names = _create_ssd_mobilenetv4(SSD_PATH)

            if model_hybrid is None:
                if not os.path.exists(HYBRID_JOBLIB_PATH):
                    raise FileNotFoundError(f"Model Hybrid Joblib tidak ditemukan: {HYBRID_JOBLIB_PATH}")
                bundle = joblib.load(HYBRID_JOBLIB_PATH)
                if isinstance(bundle, dict):
                    model_hybrid = bundle["model"]
                    hybrid_classes = [_normalize_category(c) for c in bundle.get("classes", ["B3", "Non-B3"])]
                else:
                    model_hybrid = bundle
                    hybrid_classes = ["B3", "Non-B3"]

            _warmup_models()
        except Exception as exc:
            raise HTTPException(status_code=500, detail=f"Gagal memuat model AI: {exc}") from exc

    return model_yolo, model_ssd, model_hybrid


@asynccontextmanager
async def lifespan(_app: FastAPI):
    get_models()
    yield


app = FastAPI(
    title="Pikas B3 Smart Hybrid AI API",
    description="Layanan deteksi sampah B3 & Non-B3 berbasis YOLO11n, SSD-MobileNetV4, dan Hybrid Random Forest.",
    lifespan=lifespan,
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


def _clamp_bbox(bbox: list[float], width: int, height: int) -> list[int]:
    x1 = max(0, min(width - 1, int(round(bbox[0]))))
    y1 = max(0, min(height - 1, int(round(bbox[1]))))
    x2 = max(x1 + 1, min(width, int(round(bbox[2]))))
    y2 = max(y1 + 1, min(height, int(round(bbox[3]))))
    return [x1, y1, x2, y2]


def _run_yolo11(img_rgb: np.ndarray, width: int, height: int, conf_thresh: float = YOLO_CONF_THRESHOLD) -> list[dict]:
    results = model_yolo.predict(img_rgb, conf=conf_thresh, imgsz=640, verbose=False)
    detections = []
    for res in results:
        for box in res.boxes:
            cls_id = int(box.cls[0].item())
            raw_name = model_yolo.names.get(cls_id, "Non-B3")
            category = _normalize_category(raw_name)
            conf = float(box.conf[0].item())
            bbox = _clamp_bbox(box.xyxy[0].tolist(), width, height)
            if (bbox[2] - bbox[0]) < 4 or (bbox[3] - bbox[1]) < 4:
                continue
            detections.append({
                "source": "yolo11",
                "category": category,
                "confidence": conf,
                "bbox": bbox,
            })
    return detections


@torch.no_grad()
def _run_ssd_mobilenetv4(pil_img: Image.Image, width: int, height: int, conf_thresh: float = SSD_CONF_THRESHOLD) -> list[dict]:
    img_resized = pil_img.resize((SSD_IMG_SIZE, SSD_IMG_SIZE), Image.BILINEAR)
    img_tensor = TF.to_tensor(img_resized).to(DEVICE)
    pred = model_ssd([img_tensor])[0]

    keep = pred["scores"] >= conf_thresh
    boxes = pred["boxes"][keep].detach().cpu().numpy()
    scores = pred["scores"][keep].detach().cpu().numpy()
    labels = pred["labels"][keep].detach().cpu().numpy()

    scale_x = width / float(SSD_IMG_SIZE)
    scale_y = height / float(SSD_IMG_SIZE)

    detections = []
    for box, score, label_id in zip(boxes, scores, labels):
        idx = int(label_id)
        if idx <= 0:
            continue
        raw_name = ssd_class_names[idx - 1] if (idx - 1) < len(ssd_class_names) else SSD_ID2NAME.get(idx, "Non-B3")
        category = _normalize_category(raw_name)
        scaled = [box[0] * scale_x, box[1] * scale_y, box[2] * scale_x, box[3] * scale_y]
        bbox = _clamp_bbox(scaled, width, height)
        if (bbox[2] - bbox[0]) < 4 or (bbox[3] - bbox[1]) < 4:
            continue
        detections.append({
            "source": "ssd_mobilenetv4",
            "category": category,
            "confidence": float(score),
            "bbox": bbox,
        })
    return detections


def _compute_iou(box_a: list[float], box_b: list[float]) -> float:
    x1 = max(box_a[0], box_b[0])
    y1 = max(box_a[1], box_b[1])
    x2 = min(box_a[2], box_b[2])
    y2 = min(box_a[3], box_b[3])

    inter_w = max(0.0, x2 - x1)
    inter_h = max(0.0, y2 - y1)
    inter = inter_w * inter_h
    if inter <= 0.0:
        return 0.0

    area_a = max(0.0, (box_a[2] - box_a[0]) * (box_a[3] - box_a[1]))
    area_b = max(0.0, (box_b[2] - box_b[0]) * (box_b[3] - box_b[1]))
    union = area_a + area_b - inter
    return inter / union if union > 0.0 else 0.0


def _fuse_boxes_wbf(yolo_dets: list[dict], ssd_dets: list[dict]) -> list[dict]:
    """Gabungkan kotak deteksi YOLO11 dan SSD-MobileNetV4 yang tumpang tindih (Weighted Boxes Fusion)."""
    candidates = []
    for det in yolo_dets:
        candidates.append({**det, "loc_weight": det["confidence"] * 1.2})
    for det in ssd_dets:
        candidates.append({**det, "loc_weight": det["confidence"] * 1.0})

    candidates.sort(key=lambda d: d["loc_weight"], reverse=True)
    clusters: list[dict] = []

    for cand in candidates:
        best_idx = -1
        best_iou = 0.0
        for idx, cluster in enumerate(clusters):
            iou = _compute_iou(cand["bbox"], cluster["fused_box"])
            if iou >= WBF_IOU_THRESHOLD and iou > best_iou:
                best_iou = iou
                best_idx = idx

        if best_idx == -1:
            clusters.append({
                "boxes": [cand["bbox"]],
                "weights": [cand["loc_weight"]],
                "fused_box": [float(v) for v in cand["bbox"]],
                "yolo": det_dict_or_none(cand, "yolo11"),
                "ssd": det_dict_or_none(cand, "ssd_mobilenetv4"),
            })
        else:
            cl = clusters[best_idx]
            cl["boxes"].append(cand["bbox"])
            cl["weights"].append(cand["loc_weight"])
            w_arr = np.array(cl["weights"], dtype=np.float64)
            b_arr = np.array(cl["boxes"], dtype=np.float64)
            cl["fused_box"] = (b_arr * w_arr[:, None]).sum(axis=0) / w_arr.sum()

            if cand["source"] == "yolo11":
                if cl["yolo"] is None or cand["confidence"] > cl["yolo"]["confidence"]:
                    cl["yolo"] = cand
            elif cand["source"] == "ssd_mobilenetv4":
                if cl["ssd"] is None or cand["confidence"] > cl["ssd"]["confidence"]:
                    cl["ssd"] = cand

    return clusters


def det_dict_or_none(cand: dict, source_name: str) -> Optional[dict]:
    return cand if cand["source"] == source_name else None


def _classify_crop_hybrid(crop_bgr: np.ndarray) -> tuple[float, float]:
    """Ekstrak 400 fitur HSV+GLCM+LBP+HOG dan prediksi probabilitas (B3, Non-B3)."""
    feats = features_from_bgr(crop_bgr).reshape(1, -1)
    proba = model_hybrid.predict_proba(feats)[0]

    b3_idx = hybrid_classes.index("B3") if "B3" in hybrid_classes else 0
    nonb3_idx = hybrid_classes.index("Non-B3") if "Non-B3" in hybrid_classes else 1
    return float(proba[b3_idx]), float(proba[nonb3_idx])


def _apply_final_nms(detections: list[dict], iou_thresh: float = FINAL_NMS_IOU_THRESHOLD) -> list[dict]:
    if len(detections) <= 1:
        return detections
    ordered = sorted(detections, key=lambda d: d["confidence"], reverse=True)
    kept = []
    for cand in ordered:
        if all(_compute_iou(cand["bbox"], k["bbox"]) < iou_thresh for k in kept):
            kept.append(cand)
    return kept


def _run_fast_pipeline(pil_img: Image.Image, img_rgb: np.ndarray, width: int, height: int) -> list[dict]:
    """Pipeline cepat untuk kamera live: utamakan YOLO11n (conf sensitif), fallback ke SSD+RF jika kosong."""
    raw_dets = _run_yolo11(img_rgb, width, height, conf_thresh=YOLO_FAST_CONF_THRESHOLD)
    if raw_dets:
        return [
            {
                "label": _format_display_label(d["category"]),
                "category": d["category"],
                "confidence": round(max(0.0, min(1.0, float(d["confidence"]))), 4),
                "bbox": d["bbox"],
                "sources": ["yolo11"],
            }
            for d in raw_dets
        ]

    # Fallback ringan bila YOLO11n tidak menangkap objek transparan/blur di webcam
    ssd_dets = _run_ssd_mobilenetv4(pil_img, width, height, conf_thresh=SSD_FAST_CONF_THRESHOLD)
    total_area = max(1.0, float(width * height))
    img_bgr = None
    fallback_results = []

    for d in ssd_dets:
        x1, y1, x2, y2 = d["bbox"]
        area_ratio = ((x2 - x1) * (y2 - y1)) / total_area
        # Abaikan kotak raksasa latar ruangan dari anchor 1x1 yang tidak yakin
        if area_ratio > 0.52 and d["confidence"] < 0.65:
            continue

        if img_bgr is None:
            img_bgr = cv2.cvtColor(img_rgb, cv2.COLOR_RGB2BGR)
        crop_bgr = img_bgr[y1:y2, x1:x2]
        if crop_bgr.size == 0:
            continue

        p_rf_b3, p_rf_nonb3 = _classify_crop_hybrid(crop_bgr)
        p_s = max(0.0, min(1.0, float(d["confidence"])))
        score_b3 = 0.35 * (p_s if d["category"] == "B3" else (1.0 - p_s)) + 0.65 * p_rf_b3
        score_nonb3 = 0.35 * (p_s if d["category"] == "Non-B3" else (1.0 - p_s)) + 0.65 * p_rf_nonb3
        total_score = score_b3 + score_nonb3

        if score_b3 >= score_nonb3:
            category = "B3"
            confidence = score_b3 / total_score if total_score > 0 else 0.5
        else:
            category = "Non-B3"
            confidence = score_nonb3 / total_score if total_score > 0 else 0.5

        fallback_results.append({
            "label": _format_display_label(category),
            "category": category,
            "confidence": round(max(0.0, min(1.0, float(confidence))), 4),
            "bbox": d["bbox"],
            "sources": ["ssd_mobilenetv4", "hybrid_rf"],
        })

    return _apply_final_nms(fallback_results)


def _run_hybrid_pipeline(pil_img: Image.Image, img_rgb: np.ndarray, width: int, height: int) -> list[dict]:
    yolo_dets = _run_yolo11(img_rgb, width, height)
    ssd_dets = _run_ssd_mobilenetv4(pil_img, width, height)

    clusters = _fuse_boxes_wbf(yolo_dets, ssd_dets)
    if not clusters:
        return []

    img_bgr = cv2.cvtColor(img_rgb, cv2.COLOR_RGB2BGR)
    results = []

    for cl in clusters:
        bbox = _clamp_bbox(cl["fused_box"], width, height)
        crop_bgr = img_bgr[bbox[1]:bbox[3], bbox[0]:bbox[2]]
        if crop_bgr.size == 0:
            continue

        p_rf_b3, p_rf_nonb3 = _classify_crop_hybrid(crop_bgr)

        score_b3 = WEIGHT_RF * p_rf_b3
        score_nonb3 = WEIGHT_RF * p_rf_nonb3
        sources = ["hybrid_rf"]

        if cl["yolo"] is not None:
            p_y = 0.60 + 0.40 * max(0.0, min(1.0, cl["yolo"]["confidence"]))
            if cl["yolo"]["category"] == "B3":
                score_b3 += WEIGHT_YOLO * p_y
                score_nonb3 += WEIGHT_YOLO * (1.0 - p_y)
            else:
                score_nonb3 += WEIGHT_YOLO * p_y
                score_b3 += WEIGHT_YOLO * (1.0 - p_y)
            sources.append("yolo11")

        if cl["ssd"] is not None:
            p_s = 0.60 + 0.40 * max(0.0, min(1.0, cl["ssd"]["confidence"]))
            if cl["ssd"]["category"] == "B3":
                score_b3 += WEIGHT_SSD * p_s
                score_nonb3 += WEIGHT_SSD * (1.0 - p_s)
            else:
                score_nonb3 += WEIGHT_SSD * p_s
                score_b3 += WEIGHT_SSD * (1.0 - p_s)
            sources.append("ssd_mobilenetv4")

        total_score = score_b3 + score_nonb3
        if score_b3 >= score_nonb3:
            category = "B3"
            confidence = score_b3 / total_score if total_score > 0 else 0.5
        else:
            category = "Non-B3"
            confidence = score_nonb3 / total_score if total_score > 0 else 0.5

        confidence = round(max(0.0, min(1.0, float(confidence))), 4)
        results.append({
            "label": _format_display_label(category),
            "category": category,
            "confidence": confidence,
            "bbox": bbox,
            "sources": sources,
        })

    return _apply_final_nms(results)


@app.get("/")
def root():
    return {
        "service": "Pikas B3 Smart Hybrid AI API",
        "status": "running",
        "endpoints": {"health": "/health", "detect": "/detect"},
    }


@app.get("/health")
def health_check():
    status_models = {
        "yolo11": model_yolo is not None,
        "ssd_mobilenetv4": model_ssd is not None,
        "hybrid_classifier": model_hybrid is not None,
    }
    return {
        "status": "ok",
        "all_models_loaded": all(status_models.values()),
        "models": status_models,
        "device": str(DEVICE),
    }


@app.post("/detect")
async def detect(
    request: Request,
    image: UploadFile = File(...),
    mode: Optional[str] = Form(default=None),
):
    get_models()

    resolved_mode = (mode or request.query_params.get("mode") or "hybrid").strip().lower()
    if resolved_mode not in ("fast", "hybrid"):
        raise HTTPException(
            status_code=400,
            detail=f"Parameter mode tidak valid: '{resolved_mode}'. Gunakan 'fast' atau 'hybrid'.",
        )

    contents = await image.read()
    if not contents:
        raise HTTPException(status_code=400, detail="File gambar kosong.")

    try:
        pil_img = ImageOps.exif_transpose(Image.open(io.BytesIO(contents))).convert("RGB")
    except Exception as exc:
        raise HTTPException(status_code=400, detail=f"Gagal membaca gambar: {exc}") from exc

    width, height = pil_img.size
    img_rgb = np.array(pil_img)

    t0 = time.perf_counter()
    if resolved_mode == "fast":
        detections = _run_fast_pipeline(pil_img, img_rgb, width, height)
    else:
        detections = _run_hybrid_pipeline(pil_img, img_rgb, width, height)

    inference_ms = round((time.perf_counter() - t0) * 1000.0, 2)

    return {
        "success": True,
        "mode_used": resolved_mode,
        "inference_ms": inference_ms,
        "total": len(detections),
        "detections": detections,
    }


if __name__ == "__main__":
    host = os.environ.get("HOST", "127.0.0.1")
    port = int(os.environ.get("PORT", 8001))
    uvicorn.run(app, host=host, port=port)
