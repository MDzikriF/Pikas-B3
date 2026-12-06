# Product Requirements Document (PRD) — Pikas B3

**Nama Produk:** Pikas B3 (*Pilih Sampah Cerdas B3*)  
**Versi Dokumen:** 1.0  
**Status:** Siap Implementasi (Redesign & Upgrade Hybrid AI)  
**Target Platform:** Web Responsif (*Mobile-First* untuk Smartphone & Desktop)  

---

## 1. Ringkasan Produk & Tujuan

**Pikas B3** adalah aplikasi web pintar yang membantu masyarakat umum mengenali dan memilah sampah **Berbahaya & Beracun (B3)** dan **Sampah Biasa (Non-B3)** hanya lewat kamera HP atau unggahan foto, sekaligus memberikan panduan penanganan aman dan peta lokasi pembuangan resmi terdekat (Bank Sampah & Drop Box B3).

### Tujuan Utama Proyek
1. **Perubahan Identitas & Desain (Redesign):** Mengubah seluruh tampilan lama (*WasteGuard*) menjadi identitas baru **Pikas B3** sesuai 11 layar desain di `docs/design/Desktop - 1.png` hingga `Desktop - 11.png`.
2. **Bahasa Ramah Orang Awam:** Menghindari istilah teknis AI yang membingungkan pada layar pengguna (seperti *confidence threshold*, *bounding box*, atau *inference*), dan menggantinya dengan bahasa sehari-hari yang langsung dipahami siapa saja.
3. **Upgrade Mesin AI Hybrid (3 Model):** Mengganti model lama (YOLOv8 + MobileNetV2 TensorFlow) menjadi sistem **Smart Hybrid** berbasis **YOLO11n + SSD-MobileNetV4 + Random Forest** yang ringan di kamera HP namun sangat teliti saat analisis foto.
4. **Menuntaskan Fitur yang Belum Berfungsi:** Memperbaiki *error* halaman Edukasi (`/edukasi`), menghidupkan seluruh tautan mati di Footer, membangun Peta Lokasi Bank Sampah & Drop Box B3, serta menyiapkan konfigurasi *hosting* publik (Vercel + Cloud Database + Hugging Face Spaces).

---

## 2. Pedoman Bahasa & Penamaan Antarmuka (Ramah Orang Umum)

Agar masyarakat umum nyaman menggunakan aplikasi ini di *smartphone*, seluruh teks di antarmuka **wajib** mengikuti kamus istilah berikut:

| Istilah Teknis (Jangan Tampilkan Mentah) | Penamaan Ramah Umum di UI Pikas B3 |
| :--- | :--- |
| Object Detection / Inference | **Cek Sampah** / **Pindai Sampah** |
| Confidence Score | **Tingkat Keyakinan** (misal: *95% Yakin*) |
| Class: B3 | **Sampah Berbahaya (B3)** *(Badge Merah)* |
| Class: Non-B3 | **Sampah Biasa (Non-B3)** *(Badge Hijau)* |
| Fast Mode (YOLO11 Only) | **Mode Cepat (Kamera Langsung)** |
| Full Hybrid Mode (3 Model) | **Mode Teliti (3 Pemeriksaan AI)** |
| Bounding Box | **Kotak Penanda Objek** |
| TPS / Drop Box B3 | **Lokasi Buang Sampah & Bank Sampah** |
| History Log | **Riwayat Pengecekan** |

---

## 3. Arsitektur Sistem & Rencana Hosting

Aplikasi dibangun agar dapat diakses dari *smartphone* mana pun melalui HTTPS (syarat wajib agar kamera HP bisa dibuka di browser).

```text
[Browser Smartphone / Desktop (HTTPS)]
        │
        ▼
[Web App Laravel 11 — Hosting di Vercel]
   ├── Halaman: Beranda, Cek Sampah, Peta Lokasi, Riwayat, Edukasi, Info Footer
   ├── Database: PostgreSQL Cloud (Supabase / Neon) — pengganti SQLite lokal
   └── Penyimpanan Foto: Supabase Storage / Cloudinary (atau thumbnail terkompresi)
        │  REST API (POST /detect)
        ▼
[AI Microservice FastAPI — Hosting di Hugging Face Spaces (Docker, 16GB RAM)]
   ├── Model 1: YOLO11n (python_service/models/yolo11n_best.pt)
   ├── Model 2: SSD-MobileNetV4 (python_service/models/best_waste_ssd.pt)
   └── Model 3: Random Forest (python_service/models/model_hybrid_b3.joblib + fitur.py)
```

### Aturan Kinerja AI (*Smart Hybrid*)
* **Mode Cepat (Kamera Langsung di HP):** Menggunakan **YOLO11n** saja agar video kamera di HP tetap lancar dan tidak patah-patah. Menggunakan kamera belakang HP secara otomatis (`facingMode: "environment"`).
* **Mode Teliti (Unggah Foto / Tombol "Analisis Mendalam"):** Menjalankan ketiga model secara **Hybrid**:
  1. **YOLO11n** dan **SSD-MobileNetV4** mendeteksi objek lalu menggabungkan kotak deteksi yang tumpang tindih (*Weighted Boxes Fusion* / pencocokan IoU).
  2. Setiap potongan gambar objek (*crop*) diekstrak fiturnya lewat `fitur.py` (`features_from_bgr`) lalu diverifikasi oleh **Random Forest**.
  3. Keputusan akhir menggunakan *weighted voting* (memberi bobot lebih tinggi pada model dengan akurasi/presisi terbaik).
* **Pembersihan Legacy:** Menghapus seluruh ketergantungan TensorFlow, `yolov8n.pt`, dan `model_b3_final.h5` agar server AI jauh lebih ringan dan cepat *start*.

---

## 4. Spesifikasi Fitur & Halaman

### 4.1 Navigasi Utama & Identitas Visual
* **Navbar (Hijau Tua `#0F6A34` / sesuai mockup):**
  * Kiri: Logo **Pikas B3** (SVG bersih, tidak ada lagi kata *WasteGuard*).
  * Tengah: `Beranda`, `Cek Sampah`, `Lokasi Buang`, `Riwayat`, `Edukasi`.
  * Kanan: Tombol aksi utama `Mulai Cek` (mengarah ke `/deteksi`).
  * **Mobile:** Otomatis berubah menjadi tombol menu (*hamburger menu*) yang rapi di layar HP.
* **Footer (Gelap `#0F172A`):**
  * Semua sisa nama *WasteGuard* diganti menjadi **Pikas B3**.
  * Tautan menu **Tentang** (`Tim Kami`, `Hubungi Kami`, `Kebijakan Privasi`, `Panduan API`) seluruhnya aktif dan mengarah ke halaman/modal nyata (tidak ada lagi `href="#"`).

### 4.2 Halaman Beranda (`/`) — Referensi: `Desktop - 1, 4, 7`
1. **Hero Section:** Judul *"Deteksi Sampah B3 & Non-B3 dengan Kecerdasan Buatan"*, penjelasan singkat ramah awam, dua tombol utama (`Mulai Cek Sekarang` dan `Pelajari Sampah B3`), serta ilustrasi pratinjau kartu hasil deteksi.
2. **Cara Mudah Cek Sampah dalam 4 Langkah:** 4 kartu bernomor (1. Foto/Arahkan Kamera → 2. Pindai Otomatis → 3. Lihat Kategori → 4. Ikuti Cara Buang Aman).
3. **Pikas B3 dalam Angka:** Banner hijau statistik ringkas (*100% Gratis*, *Cepat & Praktis*, *24/7 Akses Panduan*, *20+ Jenis Sampah*).
4. **Ajakan Mulai (CTA):** Kotak *"Sudah siap cek sampahmu?"* dengan tombol langsung ke Kamera atau Unggah Foto.

### 4.3 Halaman Cek Sampah (`/deteksi`) — Referensi: `Desktop - 2, 5, 6`
1. **Pilihan Tab:** `Kamera Langsung` (prioritas kamera belakang di HP + tombol ganti kamera depan/belakang) dan `Unggah Foto` (mendukung *drag & drop* maupun galeri HP).
2. **Pilihan Mode Analisis:** Saklar sederhana `Cepat` (Kamera Live) dan `Teliti` (3 Pemeriksaan AI untuk foto).
3. **Area Pratinjau & Hasil:** Menampilkan foto/video dengan kotak penanda warna **Merah (Sampah Berbahaya B3)** dan **Hijau (Sampah Biasa Non-B3)** serta label bahasa awam + persentase keyakinan.
4. **Panel Ringkasan & Saran Penanganan:**
   * Jumlah sampah B3 dan Non-B3 yang ditemukan.
   * **Saran Penanganan Otomatis:** Jika ada minimal 1 sampah B3, tampilkan kotak peringatan merah prioritas dengan langkah aman + tombol langsung **`Cari Lokasi Buang Terdekat`** (mengarah ke `/lokasi`).
5. **Panduan Cepat Kategori Sampah (Bagian Bawah):** Daftar contoh *Sampah Berbahaya (B3)* (baterai, lampu, obat kedaluwarsa, elektronik, kaleng cat) vs *Sampah Biasa (Non-B3)* (plastik, kertas, kardus, kaleng minuman, sisa makanan).

### 4.4 Halaman Edukasi (`/edukasi`) — Referensi: `Desktop - 8, 9, 10, 11` *(Perbaikan Error 500)*
Membuat file `resources/views/edukasi.blade.php` lengkap yang terhubung dengan `EdukasiController.php`:
1. **Pencarian Sampah Interaktif:** Kolom cari (*"Ketik nama sampah, misal: baterai, lampu, botol..."*) yang langsung memfilter panduan secara instan tanpa muat ulang halaman.
2. **Perbandingan Limbah Biasa (Non-B3) vs Limbah Berbahaya (B3):** Dua kartu berdampingan (Hijau & Merah) dengan ciri-ciri mudah dikenali.
3. **4 Kelompok Utama Sampah B3 Rumah Tangga:** (1) Elektronik & Baterai, (2) Bahan Pembersih & Kimia, (3) Obat & Medis Rumah Tangga, (4) Cat, Oli & Kaleng Semprot.
4. **Protokol Aman — 3 Langkah Membuang Sampah B3:** (1) Pisahkan & Bungkus Rapat → (2) Simpan di Tempat Kering & Aman → (3) Bawa ke Lokasi Buang Resmi + tombol **`Temukan Lokasi Buang Terdekat`**.
5. **Kuis Singkat ("Uji Pengetahuan Sampahmu"):** 5 pertanyaan pilihan ganda interaktif berbasis JavaScript dengan skor akhir dan penjelasan singkat di setiap jawaban.

### 4.5 Halaman Peta Lokasi Buang & Bank Sampah (`/lokasi`) — Inspirasi: *e-Bank Sampah DKI*
Menggantikan teks statis *"Gunakan fitur lokasi..."* menjadi fitur peta nyata tanpa biaya API Google Maps:
1. **Peta Interaktif (Leaflet.js + OpenStreetMap):** Menampilkan pin berkode warna untuk **Bank Sampah Induk (BSI)**, **Bank Sampah Unit (BSU)**, dan **Drop Box Khusus B3 / e-Waste**.
2. **Filter & Pencarian:** Filter berdasarkan jenis fasilitas (`Semua`, `Drop Box B3`, `Bank Sampah Induk`, `Bank Sampah Unit`), filter wilayah, serta pencarian nama/alamat.
3. **Tombol "Cari Terdekat dari Saya" (GPS Browser):** Mengambil koordinat pengguna, mengurutkan daftar lokasi dari yang paling dekat, dan menampilkan estimasi jarak (km).
4. **Kartu Detail Lokasi:** Menampilkan nama tempat, jenis sampah yang diterima, alamat, jam buka, serta tombol **`Buka Rute di Google Maps`** yang langsung membuka navigasi di HP pengguna.
5. **Data Awal (*Seeder*):** Menyediakan minimal 12–15 titik realistis (contoh area DKI Jakarta / `[Wilayah Placeholder]`) di tabel database `waste_locations` agar mudah ditambah/diubah nanti.

### 4.6 Halaman Riwayat Pengecekan (`/riwayat`) — Referensi: `Desktop - 3`
1. **4 Kartu Ringkasan:** Total Pengecekan, Total Sampah B3, Total Sampah Biasa, dan Rata-rata Tingkat Keyakinan.
2. **Filter & Pencarian:** Tombol filter (`Semua`, `B3`, `Non-B3`, `Hari Ini`), kotak cari, tombol `Unduh Laporan (CSV)`, dan `Hapus Semua`.
3. **Tabel / Kartu Riwayat (Responsif di HP):** Menampilkan foto mini (*thumbnail*), kategori, tingkat keyakinan (*progress bar*), waktu, serta tombol lihat detail (modal) dan hapus.

### 4.7 Halaman Informasi Footer (Menggantikan Link Mati `#`)
Menggunakan teks *placeholder* yang rapi dan mudah diganti oleh pemilik proyek:
* **Tim Kami (`/tentang/tim`):** Kartu profil untuk `[Nama Anggota 1 — Pengembang YOLO11 & Web]`, `[Nama Anggota 2 — Pengembang SSD-MobileNetV4]`, `[Nama Anggota 3 — Pengembang Random Forest]`, dan `[Nama Dosen Pembimbing]`.
* **Hubungi Kami (`/tentang/kontak`):** Informasi `[email@pikasb3-placeholder.com]`, `[Alamat Kampus / Organisasi Placeholder]`, serta formulir pesan sederhana.
* **Kebijakan Privasi (`/tentang/privasi`):** Penjelasan transparan dengan bahasa awam bahwa foto kamera hanya digunakan untuk mengenali jenis sampah dan tidak disebarluaskan.
* **Panduan API (`/tentang/api-docs`):** Dokumentasi ringkas endpoint `POST /api/detect` untuk kebutuhan pengujian teknis.

---

## 5. Persyaratan Teknis & Deployment

1. **Kompatibilitas Vercel (`api/index.php` & `vercel.json`):**
   * Membuat entrypoint `api/index.php` yang memuat `public/index.php` Laravel secara aman.
   * Menyesuaikan konfigurasi cache/view/storage Laravel ke `/tmp` saat berjalan di lingkungan *serverless* Vercel.
2. **Database Fleksibel (Lokal & Cloud):**
   * Tetap mendukung `SQLite` saat dijalankan lokal (`php artisan serve`), dan langsung mendukung `PostgreSQL` (Supabase/Neon) cukup dengan mengganti variabel di `.env`.
3. **Keamanan & Validasi:**
   * Validasi ukuran dan format file unggahan (maksimal 5 MB; JPG, JPEG, PNG, WEBP).
   * Penanganan pesan error yang ramah jika server AI sedang *sleep/loading* (misal: *"Sistem AI sedang bersiap, silakan coba lagi dalam beberapa detik"*).

---

## 6. Kriteria Selesai (*Definition of Done*)

- [ ] Seluruh 11 layar desain **Pikas B3** terimplementasi dengan responsif di layar HP (lebar 360px–430px) dan Desktop, tanpa sisa teks/logo *WasteGuard*.
- [ ] Tidak ada halaman *error* 500 (`/edukasi` berjalan penuh beserta kuis) dan tidak ada link mati (`href="#"`) di seluruh Navbar & Footer.
- [ ] Layanan Python FastAPI berhasil memuat `yolo11n_best.pt`, `best_waste_ssd.pt`, dan `model_hybrid_b3.joblib` + `fitur.py` tanpa TensorFlow, serta menyediakan `Dockerfile` siap deploy ke Hugging Face Spaces.
- [ ] Fitur Peta Lokasi Bank Sampah & Drop Box B3 (`/lokasi`) berfungsi dengan peta Leaflet, filter, GPS terdekat, dan tombol rute Google Maps.
- [ ] Entrypoint `api/index.php` tersedia dan panduan singkat *deploy* (Vercel + Supabase + Hugging Face Spaces) terdokumentasi di `README.md`.