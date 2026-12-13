
# inference_b3.py - prediksi 1 gambar B3 / non-B3 memakai file knn_b3.joblib
# pakai: python inference_b3.py foto.jpg [knn_b3.joblib]
import sys, joblib, torch
from PIL import Image
from torchvision import models, transforms

def buka_rgb(path):
    im = Image.open(path)
    if im.mode in ("RGBA", "LA") or (im.mode == "P" and "transparency" in im.info):
        im = im.convert("RGBA")
        bg = Image.new("RGBA", im.size, (255, 255, 255, 255))
        bg.alpha_composite(im)
        return bg.convert("RGB")
    return im.convert("RGB")

def muat(path_model="knn_b3.joblib"):
    d = joblib.load(path_model)
    dev = "cuda" if torch.cuda.is_available() else "cpu"
    if d["backbone"] == "resnet50":
        bb = models.resnet50(weights=models.ResNet50_Weights.DEFAULT); bb.fc = torch.nn.Identity()
    else:
        bb = models.efficientnet_b0(weights=models.EfficientNet_B0_Weights.DEFAULT); bb.classifier = torch.nn.Identity()
    return d, bb.eval().to(dev), dev

def prediksi(path_gambar, d, bb, dev):
    tfm = transforms.Compose([transforms.Resize((224, 224)), transforms.ToTensor(),
                              transforms.Normalize([0.485, 0.456, 0.406], [0.229, 0.224, 0.225])])
    x = tfm(buka_rgb(path_gambar)).unsqueeze(0).to(dev)
    with torch.inference_mode():
        with torch.autocast(device_type="cuda", dtype=torch.float16, enabled=(dev == "cuda")):
            f = (bb(x) + bb(torch.flip(x, dims=[3]))) / 2
        f = torch.nn.functional.normalize(f.float(), dim=1).cpu().numpy()
    p_b3 = float(d["model"].predict_proba(f)[0, 0])
    label = d["classes"][0] if p_b3 >= d["thr_b3"] else d["classes"][1]
    return label, p_b3

if __name__ == "__main__":
    d, bb, dev = muat(sys.argv[2] if len(sys.argv) > 2 else "knn_b3.joblib")
    label, p = prediksi(sys.argv[1], d, bb, dev)
    print(f"{label} (P_B3={p:.3f}, ambang={d['thr_b3']:.2f})")
