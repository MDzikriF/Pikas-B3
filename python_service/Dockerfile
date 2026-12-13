FROM python:3.11-slim

ENV PYTHONDONTWRITEBYTECODE=1 \
    PYTHONUNBUFFERED=1 \
    HOME=/home/user \
    PATH="/home/user/.local/bin:${PATH}" \
    YOLO_CONFIG_DIR=/tmp/ultralytics \
    MPLCONFIGDIR=/tmp/matplotlib \
    HF_HOME=/tmp/huggingface \
    TORCH_HOME=/home/user/.cache/torch \
    PORT=7860

RUN apt-get update && apt-get install -y --no-install-recommends \
    libglib2.0-0 \
    libgomp1 \
    && rm -rf /var/lib/apt/lists/*

RUN useradd -m -u 1000 user
WORKDIR /app

COPY --chown=user:user requirements.txt .
RUN pip install --no-cache-dir --upgrade pip \
    && pip install --no-cache-dir torch torchvision --index-url https://download.pytorch.org/whl/cpu \
    && pip install --no-cache-dir -r requirements.txt

RUN mkdir -p /tmp/ultralytics /tmp/matplotlib /tmp/huggingface /home/user/.cache/torch \
    && python -c "from torchvision import models; models.resnet50(weights=models.ResNet50_Weights.DEFAULT)" \
    && chown -R user:user /tmp/ultralytics /tmp/matplotlib /tmp/huggingface /home/user/.cache

COPY --chown=user:user app.py knn_verifier.py ./
COPY --chown=user:user models/yolo11n_best.pt models/best_waste_ssd.pt models/knn_b3.joblib models/knn_b3_meta.json ./models/

USER user
EXPOSE 7860

CMD ["uvicorn", "app:app", "--host", "0.0.0.0", "--port", "7860"]
