# Pikas B3 — Pilih Sampah Cerdas B3 & Non-B3

**Pikas B3** adalah aplikasi web pintar berbasis **Laravel 11** dan **FastAPI Smart Hybrid AI** yang membantu masyarakat mengenali serta memilah **Sampah Berbahaya & Beracun (B3)** dan **Sampah Biasa (Non-B3)** menggunakan kamera HP atau unggah foto, lengkap dengan panduan penanganan aman, kuis edukasi, riwayat pengecekan, dan peta lokasi **Drop Box B3 & Bank Sampah**.

---

## Arsitektur Sistem

- **Web App (Laravel 11)**: Beranda (`/`), Cek Sampah (`/deteksi`), Peta Lokasi (`/lokasi`), Riwayat (`/riwayat`), Edukasi (`/edukasi`), dan halaman informasi (`/tentang/*`).
- **AI Microservice (`python_service/`)**: FastAPI yang memuat 3 model sekaligus:
  1. `python_service/models/yolo11n_best.pt` (YOLO11n — Mode Cepat untuk kamera langsung & detektor utama).
  2. `python_service/models/best_waste_ssd.pt` (SSD-MobileNetV4 — detektor multi-skala 320x320).
  3. `python_service/models/knn_b3.joblib` + `python_service/knn_verifier.py` (Verifikator ResNet50 + Batch TTA + PCA128 + KNN dengan `thr_b3 = 0.58` & pencocokan jenis benda pada Mode Teliti).
- **Database**: `SQLite` untuk lokal (`database/database.sqlite`), dan `PostgreSQL` (Supabase / Neon) untuk produksi.

---

## Cara Menjalankan di Lokal

Pastikan sudah terpasang **PHP >= 8.2**, **Composer**, dan **Python 3.11**.

### 1. Setup Laravel (Satu Kali)

```powershell
# Salin konfigurasi contoh jika .env belum ada
copy .env.example .env

# Instal dependensi PHP
composer install

# Generate key (jika APP_KEY masih kosong)
php artisan key:generate

# Buat database SQLite (jika belum ada) & jalankan migrasi + seeder 15 titik lokasi
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate
php artisan db:seed --class=WasteLocationSeeder

# Buat tautan public/storage untuk thumbnail riwayat
php artisan storage:link
```

Pastikan pada `.env` lokal terdapat:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
PYTHON_AI_URL=http://127.0.0.1:8001
```

### 2. Jalankan Python AI Service (Terminal 1)

```powershell
cd python_service

# Jika venv belum dibuat:
# python -m venv venv
# .\venv\Scripts\Activate.ps1
# pip install -r requirements.txt

.\venv\Scripts\Activate.ps1
python app.py
```

Service AI berjalan di `http://127.0.0.1:8001`. Cek status model di `http://127.0.0.1:8001/health`.

### 3. Jalankan Web Server Laravel (Terminal 2)

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Buka **`http://127.0.0.1:8000`** di browser. *(Gunakan `127.0.0.1` / `localhost` atau `HTTPS` agar izin kamera HP/browser berfungsi normal).*

---

## Panduan Deploy ke Produksi (Gratis / Serverless)

### 1. Deploy Python AI Service ke Hugging Face Spaces (Docker)

1. Buat Space baru di Hugging Face Spaces dengan SDK **Docker** (blank) dan hardware **CPU basic (16 GB RAM)**.
2. Unggah seluruh isi folder `python_service/` yang aktif (`README.md`, `Dockerfile`, `.dockerignore`, `requirements.txt`, `app.py`, `knn_verifier.py`, dan folder `models/` berisi `yolo11n_best.pt`, `best_waste_ssd.pt`, `knn_b3.joblib`, `knn_b3_meta.json`).
   - Pastikan file bobot besar (`.pt`, `.joblib`) diunggah dengan **Git LFS** (`git lfs track "*.pt" "*.joblib"`).
3. `python_service/Dockerfile` sudah mengunduh bobot `ResNet50_Weights.DEFAULT` saat *build* dan berjalan pada port `7860` (`CMD ["uvicorn", "app:app", "--host", "0.0.0.0", "--port", "7860"]`).
4. Setelah status Space menjadi **Running**, uji `https://<username>-<space-name>.hf.space/health` dan salin URL Space tersebut untuk dipakai di Vercel (`PYTHON_AI_URL`).

### 2. Siapkan Database PostgreSQL di Supabase atau Neon

1. Buat project PostgreSQL baru di **Supabase** atau **Neon**.
2. Ambil connection string PostgreSQL (beserta parameter `?sslmode=require`).
3. Jalankan migrasi & seeder ke database cloud tersebut dari terminal lokal dengan mengisi sementara koneksi `pgsql`:
   ```powershell
   php artisan migrate --force
   php artisan db:seed --class=WasteLocationSeeder --force
   ```

### 3. Deploy Web App Laravel ke Vercel

Repository sudah menyertakan `vercel.json` (`vercel-php@0.7.3`) dan entrypoint `api/index.php` yang otomatis mengarahkan cache, view terkompilasi, sesi, dan storage sementara ke `/tmp` saat `VERCEL=1`.

1. Hubungkan repository ke **Vercel** (Framework Preset: *Other*).
2. Tambahkan **Environment Variables** di Project Settings Vercel:
   - `APP_NAME="Pikas B3"`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY=base64:...` *(salin dari `php artisan key:generate --show`)*
   - `APP_URL=https://<nama-app>.vercel.app`
   - `VERCEL=1`
   - `LOG_CHANNEL=stderr`
   - `DB_CONNECTION=pgsql`
   - `DB_URL=postgresql://<user>:<password>@<host>:5432/<db>?sslmode=require`
   - `DB_SSLMODE=require`
   - `SESSION_DRIVER=database` *(atau `file` untuk sesi ringan di `/tmp`)*
   - `CACHE_STORE=database` *(atau `file`)*
   - `PYTHON_AI_URL=https://<username>-<space-name>.hf.space`
   - `PYTHON_AI_TIMEOUT=55`
3. Deploy project dan verifikasi seluruh rute (`/`, `/deteksi`, `/lokasi`, `/riwayat`, `/edukasi`, `/tentang/tim`, `/tentang/kontak`, `/tentang/privasi`, `/tentang/api-docs`).

---

## Ringkasan API

- `POST /api/detect` (`image`: file gambar max 10 MB, `mode`: `fast` | `hybrid`): melakukan pengecekan B3 vs Non-B3, menyimpan ke tabel `detections`, dan mengembalikan JSON (`success`, `mode_used`, `inference_ms`, `detections`).
- `GET /lokasi` (HTML, atau JSON bila header `Accept: application/json`): daftar lokasi Drop Box B3, Bank Sampah Induk, dan Bank Sampah Unit.
