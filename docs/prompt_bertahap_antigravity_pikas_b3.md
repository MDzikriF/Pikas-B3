# Panduan Prompt Bertahap untuk Antigravity — Proyek Pikas B3

> **Cara Pakai:** Jalankan prompt di bawah ini **satu per satu secara berurutan (Fase 1 → Fase 5)** di Antigravity. Tunggu satu fase selesai dan teruji jalan sebelum lanjut ke fase berikutnya agar kode tetap bersih dan tidak rusak.

---

## FASE 1 — Upgrade AI Microservice ke Hybrid (YOLO11n + SSD-MobileNetV4 + Random Forest)

```text
Baca terlebih dahulu file `docs/PRD_PIKAS_B3.md` bagian Arsitektur AI, lalu pelajari kedua file referensi di `docs/ai_references/` (`deteksi_sampah_b3_mobilenet_v2_v3_v4_L4_FIXED.ipynb` dan `Baru_Deteksi_Sampah_B3_Hybrid_FIX (1).ipynb`) serta `python_service/fitur.py`.

Tugas Fase 1:
1. Perbarui `python_service/app.py` untuk mengganti pipeline lama (YOLOv8 + TensorFlow MobileNetV2) menjadi arsitektur **Smart Hybrid** menggunakan 3 model yang sudah ada di `python_service/models/`:
   - `yolo11n_best.pt` (Ultralytics YOLO11)
   - `best_waste_ssd.pt` (salin definisi arsitektur SSD-MobileNetV4, prior boxes, preprocessing 320x320, dan pemetaan label kelas persis seperti di notebook referensi `_L4_FIXED.ipynb`)
   - `model_hybrid_b3.joblib` + `python_service/fitur.py` (periksa struktur isi `.joblib` dan urutan kelas persis seperti di notebook referensi Random Forest `_FIX.ipynb`).
2. Pada endpoint `POST /detect`, dukung parameter opsional `mode`:
   - `mode="fast"` (untuk kamera langsung di HP): jalankan YOLO11n saja agar respons cepat.
   - `mode="hybrid"` (default untuk unggah foto / analisis teliti): jalankan YOLO11n + SSD-MobileNetV4, gabungkan bounding box yang tumpang tindih (IoU/Weighted Boxes Fusion), lalu crop objek dan verifikasi kelasnya dengan Random Forest menggunakan `features_from_bgr` dari `fitur.py`.
3. Pastikan respons JSON tetap kompatibel dengan `PythonDetectionService.php` di Laravel (sertakan label `B3` / `Non-B3`, `confidence`, `bbox`, `mode_used`, dan `inference_ms`).
4. Bersihkan `python_service/requirements.txt` (hapus TensorFlow & h5py; pastikan PyTorch, ultralytics, timm, scikit-learn, scikit-image, opencv-python-headless, fastapi, uvicorn, joblib tercantum rapi).
5. Buat `python_service/Dockerfile` yang siap di-deploy ke Hugging Face Spaces (port 7860) dan sediakan endpoint `GET /health` untuk mengecek status ketiga model.
6. Hapus file bobot lama `yolov8n.pt` dan `model_b3_final.h5` jika semua model baru sudah berhasil dimuat tanpa error.

Jangan ubah tampilan Blade Laravel dulu pada fase ini. Setelah selesai, jalankan tes singkat untuk memastikan server FastAPI bisa start dan memuat ketiga model.
```

---

## FASE 2 — Redesign UI/UX Global, Beranda, & Halaman Cek Sampah (Ramah Orang Umum)

```text
Baca `docs/PRD_PIKAS_B3.md` bagian 2 (Pedoman Bahasa Ramah Orang Umum) dan bagian 4.1–4.3, serta lihat seluruh referensi desain di `docs/design/Desktop - 1.png` sampai `Desktop - 7.png`.

Tugas Fase 2:
1. Perbarui layout utama `resources/views/layouts/app.blade.php`:
   - Ganti total branding dari "WasteGuard" menjadi **Pikas B3** (buatkan logo SVG bersih di navbar & footer jika belum ada file gambar logo).
   - Terapkan Navbar hijau tua sesuai desain mockup dengan menu: `Beranda`, `Cek Sampah`, `Lokasi Buang`, `Riwayat`, `Edukasi`, dan tombol aksi `Mulai Cek`. Pastikan responsif dengan menu mobile (hamburger) untuk layar HP.
   - Gunakan bahasa sehari-hari yang mudah dipahami orang umum di seluruh teks UI (hindari istilah teknis AI mentah).
2. Redesign halaman Beranda (`resources/views/home.blade.php`) mengikuti `Desktop - 1.png`, `Desktop - 4.png`, dan `Desktop - 7.png` (Hero, 4 Langkah Mudah Cek Sampah, Pikas B3 dalam Angka, dan kotak Ajakan Mulai).
3. Redesign halaman Cek Sampah (`resources/views/detect.blade.php`) mengikuti `Desktop - 2.png`, `Desktop - 5.png`, dan `Desktop - 6.png`:
   - Tab `Kamera Langsung` (wajib prioritaskan kamera belakang HP `facingMode: "environment"` + tombol ganti kamera) dan tab `Unggah Foto`.
   - Tambahkan pilihan sederhana mode `Cepat` vs `Teliti (3 Pemeriksaan AI)` yang dikirim ke `/api/detect` (`mode=fast` atau `mode=hybrid`).
   - Pada panel Saran Penanganan, ubah teks statis lokasi menjadi tombol aktif **`Cari Lokasi Buang Terdekat`** yang mengarah ke `/lokasi`.
   - Tambahkan bagian Panduan Cepat Kategori Sampah (B3 vs Non-B3) di bawah area deteksi sesuai `Desktop - 6.png`.

Pastikan seluruh tampilan rapi di layar smartphone (375px) maupun desktop.
```

---

## FASE 3 — Halaman Edukasi (Perbaikan Error 500) & Redesign Halaman Riwayat

```text
Baca `docs/PRD_PIKAS_B3.md` bagian 4.4 dan 4.6, serta lihat referensi desain di `docs/design/Desktop - 3.png`, `Desktop - 8.png`, `Desktop - 9.png`, `Desktop - 10.png`, dan `Desktop - 11.png`.

Tugas Fase 3:
1. Buat file `resources/views/edukasi.blade.php` dan pastikan terhubung dengan `EdukasiController.php` dan rute `/edukasi` agar tidak lagi error 500:
   - Hero + kolom pencarian interaktif (JavaScript filter instan untuk mencari jenis sampah).
   - Kartu perbandingan Limbah Biasa (Non-B3) vs Limbah Berbahaya (B3).
   - 4 Kelompok Utama Sampah B3 Rumah Tangga (`Desktop - 8.png`).
   - Protokol Aman: 3 Langkah Membuang Sampah B3 + tombol `Temukan Lokasi Buang Terdekat` menuju `/lokasi` (`Desktop - 10.png`).
   - Kuis Interaktif "Uji Pengetahuan Sampahmu" (5 soal pilihan ganda dengan skor dan penjelasan langsung di sisi klien, mengikuti `Desktop - 11.png`).
2. Redesign halaman Riwayat (`resources/views/history.blade.php`) mengikuti `Desktop - 3.png`:
   - 4 kartu ringkasan statistik, filter (`Semua`, `B3`, `Non-B3`, `Hari Ini`), pencarian, tombol `Unduh Laporan (CSV)`, dan `Hapus Semua`.
   - Pastikan tabel/daftar riwayat nyaman dibaca di layar smartphone.
```

---

## FASE 4 — Fitur Peta Lokasi Bank Sampah & Drop Box B3 + Halaman Footer

```text
Baca `docs/PRD_PIKAS_B3.md` bagian 4.5 dan 4.7.

Tugas Fase 4:
1. Bangun fitur **Peta Lokasi Buang & Bank Sampah** di rute `/lokasi` (terinspirasi e-Bank Sampah DKI):
   - Buat migration, model `WasteLocation`, controller `LocationController`, dan seeder berisi 12–15 data titik realistis (Bank Sampah Induk, Bank Sampah Unit, dan Drop Box B3) dengan koordinat latitude/longitude.
   - Buat view `resources/views/lokasi.blade.php` menggunakan **Leaflet.js + OpenStreetMap** (via CDN, gratis tanpa API key).
   - Sediakan pin berkode warna sesuai jenis fasilitas, filter kategori, kotak pencarian, tombol GPS **`Cari Terdekat dari Saya`** (hitung jarak otomatis dengan rumus Haversine), serta tombol **`Buka Rute di Google Maps`** di setiap kartu lokasi.
2. Hidupkan seluruh tautan mati (`href="#"`) di menu Footer "Tentang" dengan membuat rute dan halaman/view nyata menggunakan teks placeholder yang rapi:
   - `/tentang/tim` (Tim Kami — placeholder nama anggota & peran)
   - `/tentang/kontak` (Hubungi Kami — placeholder email, alamat, dan form pesan)
   - `/tentang/privasi` (Kebijakan Privasi — bahasa ramah orang umum)
   - `/tentang/api-docs` (Panduan API — dokumentasi ringkas `POST /api/detect`).
```

---

## FASE 5 — Kesiapan Hosting Publik (Vercel + Cloud DB + Hugging Face Spaces)

```text
Baca `docs/PRD_PIKAS_B3.md` bagian 3 dan 5.

Tugas Fase 5:sil
1. Buat entrypoint `api/index.php` yang sesuai dengan `vercel.json` (`vercel-php@0.7.3`) agar Laravel 11 dapat berjalan di Vercel.
2. Pastikan konfigurasi Laravel siap untuk filesystem read-only di Vercel (arahkan cache/view/session ke `/tmp` saat env `VERCEL=1`), serta tetap mendukung `SQLite` untuk lokal dan `PostgreSQL` (Supabase/Neon) untuk produksi.
3. Periksa `PythonDetectionService.php` agar URL AI microservice dibaca dari env `PYTHON_AI_URL` dengan timeout yang aman dan pesan error ramah pengguna jika server AI sedang *cold start*.
4. Perbarui `README.md` dengan panduan singkat cara menjalankan di lokal serta langkah deploy ke **Hugging Face Spaces** (Python AI), **Supabase/Neon** (Database), dan **Vercel** (Laravel Web).
5. Lakukan pengecekan akhir pada seluruh rute (`/`, `/deteksi`, `/lokasi`, `/riwayat`, `/edukasi`, dan `/tentang/*`) untuk memastikan tidak ada broken link, error 500, atau sisa teks "WasteGuard".
```