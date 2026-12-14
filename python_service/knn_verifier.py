"""Verifikator klasifikasi B3 vs Non-B3 berbasis ResNet50 + TTA + PCA(128) + KNN.

Mengikuti 100% alur referensi `docs/ai_references/inference_b3.py` dan
`python_service/models/knn_b3_meta.json`, dengan optimasi batch TTA
(`2*N` tensor dalam satu kali forward pass) untuk verifikasi multi-objek WBF.
"""

from __future__ import annotations

import os
from typing import Optional, Sequence, Union

import cv2
import joblib
import numpy as np
import torch
import torch.nn as nn
import torch.nn.functional as F
from PIL import Image
from torchvision import models, transforms

CropInput = Union[np.ndarray, Image.Image]

IMAGENET_MEAN = [0.485, 0.456, 0.406]
IMAGENET_STD = [0.229, 0.224, 0.225]
INPUT_SIZE = (224, 224)
ITEM_HINT_MIN_SCORE = 0.08

# Pemetaan indeks kelas ImageNet-1K -> sub-jenis sampah spesifik (dikelompokkan ketat per kategori B3 / Non-B3)
WASTE_ITEM_MAP: dict[str, dict[str, dict]] = {
    "Non-B3": {
        "botol_plastik": {
            "label": "Botol & Kemasan Plastik",
            "indices": [898, 737, 899, 804, 631, 838, 728, 463, 455],
        },
        "kardus_kertas": {
            "label": "Kardus & Kertas",
            "indices": [478, 692, 549, 446, 681, 917, 921, 709],
        },
        "kaleng_logam": {
            "label": "Kaleng & Logam",
            "indices": [653, 412, 427, 756, 473],
        },
        "kaca_gelas": {
            "label": "Botol & Gelas Kaca",
            "indices": [440, 907, 441, 572, 504, 968, 725, 901, 883, 438, 647, 711],
        },
        "organik": {
            "label": "Sampah Organik & Sisa Makanan",
            "indices": [
                923, 931, 932, 933, 934, 935, 936, 937, 941, 943, 945, 947,
                949, 950, 951, 952, 953, 954, 955, 956, 957, 959, 961, 962,
                963, 965, 969, 987, 988, 809,
            ],
        },
        "popok_residu": {
            "label": "Popok, Tisu & Sampah Residu",
            "indices": [529, 700, 999, 591, 443],
        },
        "kain_pakaian": {
            "label": "Kain, Pakaian & Alas Kaki",
            "indices": [
                608, 610, 841, 806, 434, 721, 697, 474, 834, 869, 411, 617,
                770, 774, 502, 630, 514,
            ],
        },
    },
    "B3": {
        "elektronik_ewaste": {
            "label": "Elektronik & Gadget Bekas (e-Waste)",
            "indices": [
                487, 620, 527, 508, 673, 664, 782, 742, 761, 605, 590, 592,
                662, 632, 650, 754, 759, 732, 485, 482, 481, 848, 528, 530,
                531, 409, 826, 613, 545, 606, 859, 882, 651, 740, 844, 811,
                598,
            ],
        },
        "baterai_aki": {
            "label": "Baterai & Aki Bekas",
            "indices": [506, 626, 629, 862],
        },
        "lampu_b3": {
            "label": "Lampu Neon, CFL & LED Bekas",
            "indices": [846, 619, 818, 470],
        },
        "obat_medis": {
            "label": "Obat Kedaluwarsa & Limbah Medis",
            "indices": [720, 845, 648, 419, 643, 691, 570],
        },
        "kimia_oli_aerosol": {
            "label": "Oli, Cat, Aerosol & Bahan Kimia",
            "indices": [585, 686, 696, 804, 631, 899, 898, 711, 463],
        },
    },
}


def match_waste_item_type(
    imagenet_probs: Optional[np.ndarray],
    category: str,
    min_score: float = ITEM_HINT_MIN_SCORE,
) -> tuple[Optional[str], Optional[str], Optional[float]]:
    """Petakan probabilitas ImageNet-1K ke sub-jenis sampah sesuai kategori akhir (B3/Non-B3).

    Fungsi ini hanya memberi petunjuk nama benda untuk panduan daur ulang/nilai jual dan
    tidak pernah mengubah keputusan kategori utama B3/Non-B3 dari model skripsi.
    """
    if imagenet_probs is None or len(imagenet_probs) < 1000:
        return None, None, None

    cat_key = "B3" if str(category).strip().lower() == "b3" else "Non-B3"
    groups = WASTE_ITEM_MAP.get(cat_key, {})

    best_slug: Optional[str] = None
    best_label: Optional[str] = None
    best_score = 0.0

    for slug, info in groups.items():
        idxs = info["indices"]
        group_score = float(np.sum(imagenet_probs[idxs]))
        if group_score > best_score:
            best_score = group_score
            best_slug = slug
            best_label = info["label"]

    if best_slug is None or best_score < min_score:
        return None, None, None

    return best_slug, best_label, float(round(min(1.0, best_score), 4))


def to_rgb_white_bg(image: CropInput) -> Image.Image:
    """Konversi citra OpenCV (BGR/BGRA) atau PIL menjadi PIL RGB.

    Jika citra memiliki kanal alpha/transparansi, tempelkan ke latar putih
    sebelum konversi ke RGB (sesuai `buka_rgb` pada `inference_b3.py`).
    """
    if isinstance(image, np.ndarray):
        if image.ndim == 2:
            pil_im = Image.fromarray(image).convert("RGB")
            return pil_im
        if image.ndim == 3 and image.shape[2] == 4:
            rgba = cv2.cvtColor(image, cv2.COLOR_BGRA2RGBA)
            pil_rgba = Image.fromarray(rgba, mode="RGBA")
            bg = Image.new("RGBA", pil_rgba.size, (255, 255, 255, 255))
            bg.alpha_composite(pil_rgba)
            return bg.convert("RGB")
        if image.ndim == 3 and image.shape[2] == 3:
            rgb = cv2.cvtColor(image, cv2.COLOR_BGR2RGB)
            return Image.fromarray(rgb, mode="RGB")
        raise ValueError(f"Format array citra tidak didukung: shape={image.shape}")

    if isinstance(image, Image.Image):
        if image.mode in ("RGBA", "LA") or (image.mode == "P" and "transparency" in image.info):
            rgba = image.convert("RGBA")
            bg = Image.new("RGBA", rgba.size, (255, 255, 255, 255))
            bg.alpha_composite(rgba)
            return bg.convert("RGB")
        return image.convert("RGB")

    raise TypeError(f"Tipe citra tidak didukung: {type(image)!r}")


def calibrate_b3_probability(p_b3: float, thr_b3: float) -> float:
    """Kalibrasi probabilitas B3 terhadap ambang `thr_b3` (default 0.58).

    Memetakan `p_b3` secara kontinu dan monotonik ke rentang [0.0, 1.0] dengan
    titik tengah tepat di 0.50 saat `p_b3 == thr_b3`:
    - `p_b3 >= thr_b3` -> skor terkalibrasi >= 0.50 (mendukung B3)
    - `p_b3 <  thr_b3` -> skor terkalibrasi <  0.50 (mendukung Non-B3)
    """
    p = max(0.0, min(1.0, float(p_b3)))
    thr = max(1e-6, min(1.0 - 1e-6, float(thr_b3)))
    if p >= thr:
        return float(0.5 + 0.5 * ((p - thr) / (1.0 - thr)))
    return float(0.5 * (p / thr))


class KNNResNetVerifier:
    """Verifikator citra sampah berbasis backbone ResNet50 + Pipeline PCA(128) + KNN."""

    def __init__(self, model_path: str, device: Union[str, torch.device, None] = None):
        if not os.path.exists(model_path):
            raise FileNotFoundError(f"Model KNN verifier tidak ditemukan: {model_path}")

        bundle = joblib.load(model_path)
        if not isinstance(bundle, dict) or "model" not in bundle:
            raise ValueError(
                f"Format file {model_path} tidak valid: diharapkan dict dengan key 'model'."
            )

        self.model_path = model_path
        self.model = bundle["model"]
        self.backbone_name = str(bundle.get("backbone", "resnet50")).strip().lower()
        raw_classes = list(bundle.get("classes", ["B3", "non-B3"]))
        self.classes = [str(c) for c in raw_classes]
        self.thr_b3 = float(bundle.get("thr_b3", 0.58))
        self.algo_name = str(bundle.get("nama", "KNN"))

        # Pastikan indeks kelas B3 terdeteksi konsisten (default 0 sesuai ['B3', 'non-B3'])
        self.b3_index = 0
        for idx, cls_name in enumerate(self.classes):
            if cls_name.strip().lower() == "b3":
                self.b3_index = idx
                break

        if device is None:
            self.device = torch.device("cuda" if torch.cuda.is_available() else "cpu")
        else:
            self.device = torch.device(device)

        self.backbone, self.imagenet_head = self._load_backbone_with_head(self.backbone_name)
        self.backbone = self.backbone.eval().to(self.device)
        self.imagenet_head = self.imagenet_head.eval().to(self.device)
        self.transform = transforms.Compose([
            transforms.Resize(INPUT_SIZE),
            transforms.ToTensor(),
            transforms.Normalize(IMAGENET_MEAN, IMAGENET_STD),
        ])

    @staticmethod
    def _load_backbone_with_head(backbone_name: str) -> tuple[nn.Module, nn.Module]:
        if backbone_name == "resnet50":
            bb = models.resnet50(weights=models.ResNet50_Weights.DEFAULT)
            head = bb.fc
            bb.fc = nn.Identity()
            return bb, head
        bb = models.efficientnet_b0(weights=models.EfficientNet_B0_Weights.DEFAULT)
        head = bb.classifier
        bb.classifier = nn.Identity()
        return bb, head

    def _extract_features_batch_tta(self, crops: Sequence[CropInput]) -> tuple[np.ndarray, np.ndarray]:
        """Ekstrak fitur L2-normalized (untuk KNN) & probabilitas ImageNet-1K dalam 1x forward pass."""
        tensors = [self.transform(to_rgb_white_bg(crop)) for crop in crops]
        x = torch.stack(tensors, dim=0).to(self.device)
        n = x.shape[0]

        # Gabungkan tensor asli [N, 3, 224, 224] dan horizontal flip menjadi [2*N, 3, 224, 224]
        x_flip = torch.flip(x, dims=[3])
        x_batch = torch.cat([x, x_flip], dim=0)

        with torch.inference_mode():
            if self.device.type == "cuda":
                with torch.autocast(device_type="cuda", dtype=torch.float16, enabled=True):
                    feats_all = self.backbone(x_batch)
            else:
                feats_all = self.backbone(x_batch)

            f_orig = feats_all[:n]
            f_flip = feats_all[n:]
            f_raw = (f_orig + f_flip) / 2.0
            f_norm = F.normalize(f_raw.float(), dim=1).cpu().numpy()

            # Head bawaan ImageNet-1K (0 MB download tambahan, <1 ms) untuk petunjuk nama benda
            logits = self.imagenet_head(f_raw.float())
            imagenet_probs = torch.softmax(logits, dim=1).cpu().numpy()

        return f_norm, imagenet_probs

    def predict_crops(self, crops: Sequence[CropInput]) -> list[dict]:
        """Verifikasi N buah crop objek sekaligus dengan batch TTA + PCA(128) + KNN."""
        if not crops:
            return []

        feats, imagenet_probs = self._extract_features_batch_tta(crops)
        proba = self.model.predict_proba(feats)

        results: list[dict] = []
        for i in range(len(crops)):
            p_b3 = float(proba[i, self.b3_index])
            p_b3 = max(0.0, min(1.0, p_b3))
            is_b3 = bool(p_b3 >= self.thr_b3)
            category = "B3" if is_b3 else "Non-B3"
            cal_b3 = calibrate_b3_probability(p_b3, self.thr_b3)

            results.append({
                "category": category,
                "is_b3": is_b3,
                "p_b3": float(p_b3),
                "p_nonb3": float(max(0.0, min(1.0, 1.0 - p_b3))),
                "calibrated_b3": float(cal_b3),
                "calibrated_nonb3": float(max(0.0, min(1.0, 1.0 - cal_b3))),
                "thr_b3": float(self.thr_b3),
                "imagenet_probs": imagenet_probs[i],
            })

        return results

    @staticmethod
    def match_item_type(
        imagenet_probs: Optional[np.ndarray],
        category: str,
    ) -> tuple[Optional[str], Optional[str], Optional[float]]:
        return match_waste_item_type(imagenet_probs, category)

    def predict_crop(self, crop: CropInput) -> dict:
        """Verifikasi satu crop objek."""
        return self.predict_crops([crop])[0]

    def warmup(self) -> None:
        """Jalankan 1x dummy inference saat startup agar request pertama cepat."""
        dummy = np.zeros((INPUT_SIZE[0], INPUT_SIZE[1], 3), dtype=np.uint8)
        self.predict_crops([dummy])
