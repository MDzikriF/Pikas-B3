import io
import logging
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

from knn_verifier import KNNResNetVerifier, to_rgb_white_bg

warnings.filterwarnings("ignore", category=InconsistentVersionWarning)
logger = logging.getLogger("pikas_b3.ai")

# --- Konfigurasi Path & Parameter Model ---
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODELS_DIR = os.path.join(BASE_DIR, "models")

YOLO11_PATH = os.path.join(MODELS_DIR, "yolo11n_best.pt")
SSD_PATH = os.path.join(MODELS_DIR, "best_waste_ssd.pt")
KNN_JOBLIB_PATH = os.path.join(MODELS_DIR, "knn_b3.joblib")

YOLO_CONF_THRESHOLD = 0.25
YOLO_FAST_CONF_THRESHOLD = 0.16
SSD_IMG_SIZE = 320
SSD_CONF_THRESHOLD = 0.35
SSD_ID2NAME = {0: "no-detection", 1: "B3", 2: "Non-B3"}

WBF_IOU_THRESHOLD = 0.45
FINAL_NMS_IOU_THRESHOLD = 0.55

# Bobot Weighted Voting untuk mode hybrid: YOLO11n (0.50) + SSD-MobileNetV4 (0.25) + KNN-ResNet50 (0.25)
WEIGHT_YOLO = 0.50
WEIGHT_SSD = 0.25
WEIGHT_KNN = 0.25

DEVICE = torch.device("cuda" if torch.cuda.is_available() else "cpu")

_model_lock = threading.Lock()
_warmed_up = False
model_yolo = None
model_ssd = None
ssd_class_names = ["B3", "Non-B3"]
knn_verifier: Optional[KNNResNetVerifier] = None
_knn_load_attempted = False
_knn_load_error: Optional[str] = None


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
        if knn_verifier is not None:
            knn_verifier.warmup()
        _warmed_up = True
    except Exception as exc:
        logger.warning("Warmup model mengalami kendala non-fatal: %s", exc)


def get_models():
    """Muat ketiga model AI secara aman (singleton thread-safe).

    Jika `knn_b3.joblib` gagal dimuat, layanan tetap aktif dengan fallback
    menggunakan YOLO11n + SSD-MobileNetV4 disertai log peringatan.
    """
    global model_yolo, model_ssd, ssd_class_names, knn_verifier, _knn_load_attempted, _knn_load_error

    if model_yolo is not None and model_ssd is not None and _knn_load_attempted:
        return model_yolo, model_ssd, knn_verifier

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
        except Exception as exc:
            raise HTTPException(status_code=500, detail=f"Gagal memuat model detektor AI: {exc}") from exc

        if not _knn_load_attempted:
            _knn_load_attempted = True
            try:
                knn_verifier = KNNResNetVerifier(KNN_JOBLIB_PATH, device=DEVICE)
                _knn_load_error = None
            except Exception as exc:
                knn_verifier = None
                _knn_load_error = str(exc)
                logger.warning(
                    "Verifikator KNN-ResNet50 (%s) gagal dimuat: %s. "
                    "Mode hybrid akan berjalan dengan fallback YOLO11n + SSD-MobileNetV4.",
                    KNN_JOBLIB_PATH,
                    exc,
                )

        _warmup_models()

    return model_yolo, model_ssd, knn_verifier


@asynccontextmanager
async def lifespan(_app: FastAPI):
    get_models()
    yield


app = FastAPI(
    title="Pikas B3 Smart Hybrid AI API",
    description=(
        "Layanan deteksi sampah B3 & Non-B3 berbasis YOLO11n, SSD-MobileNetV4, "
        "dan Verifikator KNN-ResNet50 (ResNet50 + PCA128 + KNN)."
    ),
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


def _apply_final_nms(detections: list[dict], iou_thresh: float = FINAL_NMS_IOU_THRESHOLD) -> list[dict]:
    if len(detections) <= 1:
        return detections
    ordered = sorted(detections, key=lambda d: d["confidence"], reverse=True)
    kept = []
    for cand in ordered:
        if all(_compute_iou(cand["bbox"], k["bbox"]) < iou_thresh for k in kept):
            kept.append(cand)
    return kept


def _run_fast_pipeline(img_rgb: np.ndarray, width: int, height: int) -> list[dict]:
    """Pipeline cepat untuk kamera live: hanya menggunakan YOLO11n agar real-time tetap ringan."""
    raw_dets = _run_yolo11(img_rgb, width, height, conf_thresh=YOLO_FAST_CONF_THRESHOLD)
    return [
        {
            "label": str(_format_display_label(d["category"])),
            "category": str(d["category"]),
            "confidence": float(round(max(0.0, min(1.0, float(d["confidence"]))), 4)),
            "bbox": [int(v) for v in d["bbox"]],
            "sources": ["yolo11"],
        }
        for d in raw_dets
    ]


def _run_hybrid_pipeline(pil_img: Image.Image, img_rgb: np.ndarray, width: int, height: int) -> list[dict]:
    """Pipeline teliti: YOLO11n + SSD-MobileNetV4 -> WBF -> Batch TTA KNN-ResNet50 -> Weighted Voting -> NMS."""
    yolo_dets = _run_yolo11(img_rgb, width, height)
    ssd_dets = _run_ssd_mobilenetv4(pil_img, width, height)

    clusters = _fuse_boxes_wbf(yolo_dets, ssd_dets)
    if not clusters:
        return []

    img_bgr = cv2.cvtColor(img_rgb, cv2.COLOR_RGB2BGR)
    valid_entries: list[tuple[dict, list[int], np.ndarray]] = []
    for cl in clusters:
        bbox = _clamp_bbox(cl["fused_box"], width, height)
        crop_bgr = img_bgr[bbox[1]:bbox[3], bbox[0]:bbox[2]]
        if crop_bgr.size == 0:
            continue
        valid_entries.append((cl, bbox, crop_bgr))

    if not valid_entries:
        return []

    knn_preds: Optional[list[dict]] = None
    if knn_verifier is not None:
        try:
            crops_bgr = [entry[2] for entry in valid_entries]
            knn_preds = knn_verifier.predict_crops(crops_bgr)
        except Exception as exc:
            logger.warning(
                "Inferensi verifikator KNN-ResNet50 gagal (%s). Melanjutkan dengan YOLO11n + SSD-MobileNetV4.",
                exc,
            )
            knn_preds = None

    results: list[dict] = []
    for idx, (cl, bbox, _crop) in enumerate(valid_entries):
        score_b3 = 0.0
        score_nonb3 = 0.0
        sources: list[str] = []

        if knn_preds is not None:
            k_pred = knn_preds[idx]
            # Gunakan skor terkalibrasi terhadap thr_b3 (0.58): p_b3 >= 0.58 -> mendukung B3, < 0.58 -> Non-B3
            score_b3 += WEIGHT_KNN * float(k_pred["calibrated_b3"])
            score_nonb3 += WEIGHT_KNN * float(k_pred["calibrated_nonb3"])
            sources.append("knn_resnet50")

        if cl["yolo"] is not None:
            p_y = 0.60 + 0.40 * max(0.0, min(1.0, float(cl["yolo"]["confidence"])))
            if cl["yolo"]["category"] == "B3":
                score_b3 += WEIGHT_YOLO * p_y
                score_nonb3 += WEIGHT_YOLO * (1.0 - p_y)
            else:
                score_nonb3 += WEIGHT_YOLO * p_y
                score_b3 += WEIGHT_YOLO * (1.0 - p_y)
            sources.append("yolo11")

        if cl["ssd"] is not None:
            p_s = 0.60 + 0.40 * max(0.0, min(1.0, float(cl["ssd"]["confidence"])))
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

        item_type: Optional[str] = None
        item_label: Optional[str] = None
        item_confidence: Optional[float] = None
        if knn_preds is not None and knn_verifier is not None:
            item_type, item_label, item_confidence = knn_verifier.match_item_type(
                knn_preds[idx].get("imagenet_probs"),
                category,
            )

        det_payload = {
            "label": str(_format_display_label(category)),
            "category": str(category),
            "confidence": float(round(max(0.0, min(1.0, float(confidence))), 4)),
            "bbox": [int(v) for v in bbox],
            "sources": sources,
        }
        if item_type is not None:
            det_payload["item_type"] = str(item_type)
            det_payload["item_label"] = str(item_label)
            det_payload["item_confidence"] = float(item_confidence)

        results.append(det_payload)

    return _apply_final_nms(results)


@app.get("/")
def root():
    return {
        "service": "Pikas B3 Smart Hybrid AI API",
        "status": "running",
        "models": ["YOLO11n", "SSD-MobileNetV4", "KNN-ResNet50 (ResNet50 + PCA128 + KNN)"],
        "endpoints": {"health": "/health", "detect": "/detect"},
    }


@app.get("/health")
def health_check():
    knn_loaded = knn_verifier is not None
    status_models = {
        "yolo11": model_yolo is not None,
        "ssd_mobilenetv4": model_ssd is not None,
        "knn_resnet50": knn_loaded,
    }
    return {
        "status": "ok",
        "all_models_loaded": bool(all(status_models.values())),
        "models": status_models,
        "verifier": {
            "name": "KNN-ResNet50 (ResNet50 + PCA128 + KNN)",
            "loaded": bool(knn_loaded),
            "backbone": str(knn_verifier.backbone_name) if knn_loaded else None,
            "thr_b3": float(knn_verifier.thr_b3) if knn_loaded else None,
            "error": _knn_load_error,
        },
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
        raw_pil = ImageOps.exif_transpose(Image.open(io.BytesIO(contents)))
        pil_img = to_rgb_white_bg(raw_pil)
    except Exception as exc:
        raise HTTPException(status_code=400, detail=f"Gagal membaca gambar: {exc}") from exc

    width, height = int(pil_img.size[0]), int(pil_img.size[1])
    img_rgb = np.array(pil_img)

    t0 = time.perf_counter()
    if resolved_mode == "fast":
        detections = _run_fast_pipeline(img_rgb, width, height)
    else:
        detections = _run_hybrid_pipeline(pil_img, img_rgb, width, height)

    inference_ms = float(round((time.perf_counter() - t0) * 1000.0, 2))

    return {
        "success": True,
        "mode_used": str(resolved_mode),
        "inference_ms": inference_ms,
        "total": int(len(detections)),
        "detections": detections,
    }


if __name__ == "__main__":
    host = os.environ.get("HOST", "127.0.0.1")
    port = int(os.environ.get("PORT", 8001))
    uvicorn.run(app, host=host, port=port)
