---
title: Pikas B3 AI Service
emoji: ♻️
colorFrom: green
colorTo: emerald
sdk: docker
app_port: 7860
pinned: false
---

# Pikas B3 — Smart Hybrid AI Service

Layanan REST API FastAPI untuk deteksi dan klasifikasi sampah **B3** vs **Non-B3** pada aplikasi **Pikas B3**:

- **Mode Cepat (`fast`)**: `YOLO11n` (`models/yolo11n_best.pt`) untuk kamera *real-time*.
- **Mode Teliti (`hybrid`)**: `YOLO11n` + `SSD-MobileNetV4` (`models/best_waste_ssd.pt`) → *Weighted Boxes Fusion (WBF)* → Verifikator **ResNet50 + Batch TTA + PCA(128) + KNN** (`models/knn_b3.joblib`, ambang `thr_b3 = 0.58`) + pencocokan jenis sampah otomatis → *Weighted Voting* → *Final NMS*.

## Endpoint

- `GET /health` — status pemuatan ketiga model AI dan perangkat inferensi.
- `POST /detect` — `multipart/form-data` (`image`, `mode`: `fast` | `hybrid`).
