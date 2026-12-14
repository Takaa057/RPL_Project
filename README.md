# SIFIN — Sistem Informasi Inventaris & Peminjaman Barang

**SIFIN** adalah aplikasi web berbasis **PHP (MVC)** dan **MySQL** untuk mengelola inventaris barang, transaksi keluar-masuk stok, peminjaman dan pengembalian barang, pencatatan mutasi stok (buku besar), serta pelaporan beserta ekspor PDF.

## Arsitektur & Teknologi

- **Arsitektur**: Model-View-Controller (`app/models`, `app/views`, `app/controllers`, `app/core`, dan entry point `public/`)
- **Database & Akses Data**: MySQL dengan kelas `Database` berbasis **PDO** serta alur transaksi *Header-Detail*
- **Antarmuka & Laporan**: AdminLTE 3 (Bootstrap 4) dan **FPDF** untuk cetak laporan PDF

## Fitur & Modul Utama

- **Barang Masuk & Barang Keluar**: Pencatatan transaksi *header-detail* dengan validasi stok, *rollback* saat penghapusan transaksi, dan pembaruan otomatis ke stok barang serta mutasi.
- **Data Peminjam**: Manajemen data master peminjam (tipe, identitas, kelas/unit, dan kontak).
- **Peminjaman**: Pencatatan transaksi peminjaman multi-item dengan validasi ketersediaan stok, pengurangan stok otomatis, dan pencatatan mutasi keluar (`pinjam`).
- **Pengembalian**: Proses pengembalian barang (`pengembalian` dan `pengembalian_detail`) dengan pencatatan jumlah kembali, kondisi barang (`baik`, `rusak_ringan`, `rusak_berat`, `hilang`), pembaruan status peminjaman (`dipinjam`, `kembali`, `terlambat`, `hilang`), serta pengembalian stok dan pencatatan mutasi (`kembali`).
- **Mutasi Stok**: Riwayat buku besar pergerakan stok (`masuk`, `keluar`, `pinjam`, `kembali`, `penyesuaian`) lengkap dengan stok awal, jumlah masuk/keluar, stok akhir, filter jenis mutasi, dan pencarian.
- **Laporan & Ekspor PDF**: Rekap dan rincian laporan (termasuk laporan peminjam dan pengembalian) berdasarkan rentang periode tanggal dengan opsi ekspor **PDF**.

## Struktur Direktori Utama

```text
sifin/
├── app/
│   ├── controllers/
│   ├── core/
│   ├── models/
│   └── views/
├── docs/
│   └── sifin_release_maintenance.html
├── public/
│   └── index.php
├── CHANGELOG.md
└── README.md
```

## Menjalankan di Lingkungan Lokal
- #Tempatkan folder proyek di direktori web server lokal (misalnya D:\laragon\www\sifin).

- #Buat database MySQL dan sesuaikan konfigurasi koneksi database serta base_url pada file konfigurasi di app/.

- #Pastikan tabel utama (barang, barang_masuk, barang_masuk_detail, barang_keluar, barang_keluar_detail, peminjam, peminjaman, peminjaman_detail, pengembalian, pengembalian_detail, mutasi, lokasi, users) sudah tersedia sesuai skema.

- #Akses aplikasi melalui web server lokal (Laragon / Apache).


## Dokumentasi Pengujian Perangkat Lunak (ST & UAT)

Pengembangan SIFIN dilengkapi dokumentasi konstruksi (PSR-12, penamaan, PHPDoc, dan *Code Review*) serta pengujian bertingkat:

- **Unit Testing (UT)** & **Integration Testing (IT)**: Menguji fungsi terisolasi (`App::parseURL()`, `Flasher`) serta interaksi PHP + PDO dengan tabel database (`sifin_test`).
- **System Testing (SIT / ST)**: Pengujian alur sistem utuh melalui browser (autentikasi *login/logout*, proteksi rute sesi, CRUD master & barang, alur transaksi stok/peminjaman, serta pengamanan direktori `app/`).
- **User Acceptance Testing (UAT)**: Wawancara terstruktur dan uji skenario bersama 5 responden dari 3 peran pengguna:
  - **Administrator** (Budi Santoso): Pengelolaan master data, akun pengguna, dan keamanan akses.
  - **Petugas / Operator** (Siti Rahmawati & Budi Hartono): Pencatatan barang masuk/keluar, stok, dan transaksi peminjaman/pengembalian.
  - **Pimpinan** (Indra Wijaya & Juliana Sari): Pemantauan rekapitulasi stok aset dan kebutuhan pelaporan berkala.
  - **Ringkasan Evaluasi UAT**: 80% responden (4 dari 5) menyatakan sistem diterima (dengan/tanpa revisi minor), sementara masukan Pimpinan mengenai ekspor laporan resmi dan penyempurnaan validasi/keamanan ditindaklanjuti melalui proses *Change Request*.
 
## Dokumentasi UAT (GitHub Pages)

- **Formulir Pengajuan UAT (HTML)**: [Buka Formulir Pengajuan UAT](https://takaa057.github.io/RPL_Project/docs/Formulir%20Pengajuan%20UAT.html)
- **Hasil Formulir Pengujian Sistem (UAT) SIFIN (PDF)**: [Buka Hasil Formulir UAT SIFIN](https://takaa057.github.io/RPL_Project/docs/Hasil%20Formulir%20Pengujian%20Sistem%20(UAT)%20SIFIN.pdf)
- **Laporan RPL Kelompok 1 — UAT (PDF)**: [Buka Laporan RPL Kelompok 1 (UAT)](https://takaa057.github.io/RPL_Project/docs/Laporan_RPL_KEL_1_UAT.pdf)
- **Presentasi RPL Kelompok 1 — UAT (PPTX)**: [Buka PPT RPL Kelompok 1 (UAT)](https://takaa057.github.io/RPL_Project/docs/PPT_RPL_KEL_1_UAT.pptx)




## Manajemen Pelepasan & Pemeliharaan Perangkat Lunak

Pengelolaan siklus pascarilis SIFIN menerapkan standar **Semantic Versioning (`MAJOR.MINOR.PATCH`)** dan terdokumentasi pada berkas berikut:

- **Riwayat Versi (`CHANGELOG.md`)**: Lihat [CHANGELOG.md](./CHANGELOG.md) untuk catatan perubahan per versi:
  - `v1.0.0` *(Major — Baseline)*: Rilis awal aplikasi SIFIN berbasis PHP MVC, PDO, MySQL, dan AdminLTE.
  - `v1.0.1` *(Patch)*: Perbaikan validasi sesi PHP 8, transaksi atomik PDO pada stok, peningkatan pesan *Flasher* & status pengembalian, serta pengamanan hapus via `POST` + token CSRF dan `htmlspecialchars()`.
  - `v1.1.0` *(Minor — Rencana Rilis)*: Pengembangan modul ekspor laporan rekapitulasi Pimpinan dan pembagian hak akses multi-peran (*Role-Based Access Control* / RBAC).
- **Portal Interaktif Rilis & Pemeliharaan**: Buka [docs/sifin_release_maintenance.html](./docs/sifin_release_maintenance.html) untuk mengakses:
  - **Daftar & Form *Change Request* (CRF)**: 5 usulan perubahan (`CR-2026-001` s.d. `CR-2026-005`) bersumber dari ST, UAT, dan *Code Review* beserta keputusan *Change Advisory Board* (CAB).
  - ***Deployment Checklist* & *Rollback Plan***: Daftar periksa penerapan per versi rilis dan prosedur pemulihan darurat 5 tahap (*Recovery Time Objective* / RTO maksimal 30 menit).
  - ***Maintenance Log***: Catatan kronologis aktivitas pemeliharaan berkategori *Corrective*, *Adaptive*, *Perfective*, dan *Preventive*.

## Dokumentasi Manajemen Pelepasan & Pemeliharaan (GitHub Pages)

- **Portal / Form Manajemen Pelepasan & Pemeliharaan (HTML)**: [Buka Form Manajemen Pelepasan & Pemeliharaan](https://takaa057.github.io/RPL_Project/docs/Form_SIFIN_Manajemen_Pelepasan_Pemeliharaan.html)
- **Laporan Manajemen Pelepasan SIFIN (DOCX)**: [Buka Laporan Manajemen Pelepasan SIFIN](https://takaa057.github.io/RPL_Project/docs/Laporan_RPL%20Kelompok_1_Manajemen%20Pelepasan.docx)
- **Presentasi Manajemen Pelepasan & Pemeliharaan SIFIN (PPTX)**: [Buka PPT Manajemen Pelepasan & Pemeliharaan SIFIN](https://takaa057.github.io/RPL_Project/docs/manajemen-pelepasandan-dan-pemeliharaan-sifin.pptx)


## Tim Penyusun (Kelompok 1)

- **M. Aldhira Dwiki Bagaskara (2501141002)**
- **Rocky Harafanni Harahap (2501143001)**
- **Maria Fransiska Tumanggor (2501142004)**
- **M. Farel (2501143004)**
- **M. Fikri Herdiansyah (2501143002)**
