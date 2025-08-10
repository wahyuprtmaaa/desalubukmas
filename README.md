# 🏘️ DesaLubukMas — Aplikasi Manajemen Penduduk Desa

**DesaLubukMas** adalah aplikasi berbasis web untuk membantu perangkat desa dalam mengelola data penduduk secara cepat, akurat, dan terintegrasi.  
Dibangun menggunakan **Laravel**, aplikasi ini dirancang untuk mempermudah proses administrasi kependudukan, pelaporan, dan pencetakan dokumen resmi.

---

## 📌 Fitur Utama
- 📄 **Manajemen Data Penduduk** — Tambah, edit, hapus, dan cari data penduduk.
- 🏠 **Manajemen Kartu Keluarga** — Kelola data kepala keluarga beserta anggota keluarganya.
- 📊 **Laporan & Statistik** — Menampilkan rekap jumlah penduduk berdasarkan kategori tertentu.
- 🔍 **Pencarian Cepat** — Cari data berdasarkan NIK, nama, atau alamat.
- 🔔 **Notifikasi SweetAlert** — Tampilan pesan interaktif untuk aksi CRUD.
- 👤 **Manajemen Pengguna** — Kelola akun admin dan hak akses.
- 🖨️ **Cetak Laporan** — Ekspor data dalam format PDF atau Excel.
- 🛡️ **Validasi Data** — Menjamin input data yang konsisten dan akurat.

---

## 🚀 Instalasi

Pastikan sudah menginstal **Composer**, **PHP**, **MySQL**, dan **Node.js** di perangkat Anda.  
Jalankan perintah berikut di terminal:

```bash
# 1. Clone repository
git clone https://github.com/username/desalubukmas.git
cd desalubukmas

# 2. Install dependencies PHP & Node.js
composer install
npm install
npm run dev

# 3. Konfigurasi environment
cp .env.example .env

# 4. Edit file .env untuk pengaturan database
# Contoh:
# APP_NAME="DesaLubukMas"
# APP_ENV=local
# APP_KEY=
# APP_DEBUG=true
# APP_URL=http://localhost
#
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=desalubukmas
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Generate key aplikasi
php artisan key:generate

# 6. Migrasi & seed database
php artisan migrate --seed

# 7. Jalankan server lokal
php artisan serve
