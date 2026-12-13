import numpy as np, cv2
from skimage.feature import graycomatrix, graycoprops, local_binary_pattern, hog

IMG_SIZE = 128
_PROPS = ["contrast", "dissimilarity", "homogeneity", "energy", "correlation", "ASM"]

def features_from_bgr(img):
    """Terima gambar BGR (ukuran bebas), kembalikan vektor 400 fitur."""
    img = cv2.resize(img, (IMG_SIZE, IMG_SIZE))
    hsv = cv2.cvtColor(img, cv2.COLOR_BGR2HSV)
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

    # 1) Warna: histogram HSV (16 bin per kanal) + mean & std 
    rng = [(0, 180), (0, 256), (0, 256)]
    color = []
    for ch in range(3):
        h = cv2.calcHist([hsv], [ch], None, [16], rng[ch]).flatten()
        color.extend(h / (h.sum() + 1e-7))
    color.extend(hsv.reshape(-1, 3).mean(0) / 255.0)
    color.extend(hsv.reshape(-1, 3).std(0) / 255.0)

    # 2) Tekstur: GLCM (32 level, 2 jarak x 4 sudut, dirata-rata per sudut)
    g32 = (gray // 8).astype(np.uint8)
    glcm = graycomatrix(g32, distances=[1, 3],
                        angles=[0, np.pi/4, np.pi/2, 3*np.pi/4],
                        levels=32, symmetric=True, normed=True)
    tex = []
    for p in _PROPS:
        tex.extend(graycoprops(glcm, p).mean(axis=1))

    # 3) LBP uniform (10 bin)
    lbp = local_binary_pattern(gray, 8, 1, "uniform")
    lh, _ = np.histogram(lbp, bins=10, range=(0, 10), density=True)

    # 4) HOG (gambar gray 64x64)
    hg = hog(cv2.resize(gray, (64, 64)), orientations=9,
             pixels_per_cell=(16, 16), cells_per_block=(2, 2), feature_vector=True)

    return np.concatenate([color, tex, lh, hg]).astype(np.float32)

def extract_features(path):
    try:
        img = cv2.imread(path)
        if img is None:
            return None
        return features_from_bgr(img)
    except Exception:
        return None
