# Sistem Informasi E-Business Koperasi Sekolah SMKS Kristen 1 Tomohon

Proyek Tugas Kelompok Mata Kuliah **E-Business System** (Program Studi Pendidikan Teknologi Informasi dan Komunikasi) untuk mendigitalkan layanan unit usaha **Koperasi Sekolah SMKS Kristen 1 Tomohon** menggunakan **HTML, CSS, JavaScript, PHP, dan MySQL**.

> **Catatan Etika & Simulasi:** Sistem ini adalah prototipe pembelajaran akademik. Pembayaran digital (QRIS) dan transaksi bersifat **simulasi**, bukan transaksi uang sungguhan, dan tidak mengumpulkan data pribadi sensitif siswa, guru, maupun perangkat sekolah.

---

## 1. Latar Belakang & Hasil Observasi Koperasi

| Aspek | Kondisi Hasil Wawancara | Solusi Digital di Website |
|---|---|---|
| Pengelola | Pihak sekolah / pengurus koperasi | Panel admin berbasis peran (`admin`/`petugas`) |
| Pembeli | Siswa, guru, perangkat sekolah | Katalog produk publik + akun demo / registrasi simulasi |
| Jam Operasional | 08.00 WITA sampai sekolah tutup | Ditampilkan di halaman Beranda |
| Produk | Aqua, roti, voucher WiFi, Oreo, Superstar, dll. | Katalog dinamis terhubung ke tabel `products` & `categories` |
| Produk Terlaris | Minuman dan air mineral | Rekap produk terlaris di Dashboard & Laporan |
| Pencatatan & Stok | Buku manual & cek fisik 2–3 kali sehari | Pencatatan transaksi digital, `stock_logs`, dan peringatan stok menipis |
| Pembelian | Datang langsung ke koperasi | Pemesanan online simulasi & fitur **Kasir Langsung** di panel admin |
| Pembayaran | Tunai dan QRIS | Pilihan Tunai & Simulasi QRIS (`menunggu`, `berhasil`, `gagal`) |
| Laporan | Laporan harian kepada Kepala Sekolah | Halaman Laporan Penjualan harian siap cetak (`admin/laporan.php`) |

---

## 2. Teknologi & Alur Arsitektur

- **Front-End**: HTML5, CSS3 (`css/style.css`), JavaScript (`js/script.js`), SVG aset lokal (`images/`).
- **Back-End**: PHP 8+ (`includes/init.php`, halaman pembeli, panel `admin/`, handler `proses/`).
- **Database**: MySQL / MariaDB (`koperasi_smks`) melalui **PDO Prepared Statements**.
- **Server Lokal**: XAMPP (Apache + MySQL).

### Alur Data Front-End &rarr; Back-End &rarr; Database
1. **Katalog**: `produk.php` membaca tabel `products` dan `categories` melalui PDO.
2. **Keranjang**: `proses/keranjang-proses.php` memvalidasi CSRF dan stok di database sebelum menyimpan item ke `$_SESSION['cart']`.
3. **Checkout**: `proses/transaksi-proses.php` membuka transaksi database (`beginTransaction()`), mengunci baris stok (`FOR UPDATE`), lalu menyimpan ke `orders`, `order_items`, dan `payments` dengan status awal `menunggu`.
4. **Simulasi Pembayaran & Sinkronisasi Stok**: `proses/pembayaran-proses.php` memanggil `sync_order_and_payment()` di `includes/init.php`. Jika pembayaran berubah menjadi `berhasil`, stok produk dikurangi otomatis dan dicatat di `stock_logs`; jika `gagal` / `dibatalkan`, stok tidak berkurang (atau dikembalikan jika sebelumnya berhasil).

---

## 3. Struktur Folder Proyek

```text
koperasi-smks/
├── index.php                  # Beranda & produk unggulan
├── produk.php                 # Katalog produk, pencarian, filter kategori/stok
├── detail-produk.php          # Detail produk & tambah keranjang
├── keranjang.php              # Keranjang belanja
├── checkout.php               # Ringkasan pesanan & pilih metode bayar
├── pembayaran.php             # Simulasi QRIS & konfirmasi tunai
├── struk.php                  # Struk transaksi siap cetak
├── riwayat-pesanan.php        # Riwayat pesanan pembeli
├── login.php                  # Login & Akun Demo Pembeli
├── register.php               # Registrasi akun simulasi pembeli
├── logout.php                 # Keluar & hapus sesi
├── buat-admin.php             # Setup admin awal satu kali (terkunci otomatis)
├── cek-koneksi.php            # Uji koneksi database
├── kebijakan-privasi.php      # Kebijakan privasi & minimisasi data
├── syarat-ketentuan.php       # Ketentuan penggunaan sistem simulasi
├── admin/
│   ├── dashboard.php          # Ringkasan penjualan, transaksi, & stok menipis
│   ├── produk.php             # Daftar produk & tambah kategori
│   ├── tambah-produk.php      # Form tambah produk
│   ├── edit-produk.php        # Form edit produk
│   ├── stok.php               # Monitoring stok & riwayat stock_logs
│   ├── transaksi.php          # Manajemen transaksi & kasir langsung
│   └── laporan.php            # Laporan penjualan harian & cetak kepala sekolah
├── config/
│   ├── database.example.php   # Template konfigurasi koneksi database
│   └── database.php           # Konfigurasi lokal (diabaikan oleh .gitignore)
├── includes/
│   ├── init.php               # Session, PDO, CSRF, auth guard, sync stok/bayar
│   ├── header.php / footer.php
│   └── admin-header.php / admin-footer.php
├── proses/
│   ├── login-proses.php
│   ├── keranjang-proses.php
│   ├── transaksi-proses.php
│   ├── pembayaran-proses.php
│   └── produk-proses.php
├── css/style.css
├── js/script.js
├── images/                    # Logo & ilustrasi SVG produk
├── database/koperasi.sql      # Ekspor schema & data awal MySQL
└── docs/                      # Dokumentasi desain, Gantt chart, uji, & kerangka laporan
```

---

## 4. Cara Instalasi & Menjalankan di Lokal (XAMPP)

1. Salin folder `koperasi-smks` ke `C:\xampp\htdocs\koperasi-smks`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat database `koperasi_smks` dan impor file `database/koperasi.sql` melalui **phpMyAdmin** (`http://localhost/phpmyadmin`) atau CLI MySQL.
4. Salin `config/database.example.php` menjadi `config/database.php`, lalu sesuaikan `$host`, `$dbname`, `$username`, dan `$password` lokal Anda.
5. Uji koneksi dengan membuka `http://localhost/koperasi-smks/cek-koneksi.php`.
6. Jika database belum memiliki akun admin, buka `http://localhost/koperasi-smks/buat-admin.php` untuk membuat admin pertama. (Jika sudah ada admin di database, halaman ini otomatis terkunci).
7. Akses aplikasi utama di `http://localhost/koperasi-smks/`.

---

## 5. Keamanan & Privasi

- **Password Hashing**: `password_hash(..., PASSWORD_DEFAULT)` dan `password_verify()`.
- **Prepared Statements**: Seluruh query memakai PDO prepared statements.
- **CSRF Protection**: Token CSRF pada setiap form `POST`.
- **RBAC & Session**: Pembatasan halaman `admin/` hanya untuk peran `admin` atau `petugas`, `session_regenerate_id(true)` saat login, dan cookie `httponly`.
- **Privasi Data**: Tidak menyimpan data pribadi sensitif siswa/guru; dilengkapi `kebijakan-privasi.php` dan `syarat-ketentuan.php`.

---

## 6. Dokumentasi Akademik Tambahan (`docs/`)

- `docs/01-Desain-Sistem-dan-Diagram.md` — Analisis kebutuhan, Use Case, ERD, Alur Transaksi, Wireframe.
- `docs/02-Manajemen-Proyek-dan-Gantt-Chart.md` — Pembagian peran, task breakdown, Gantt Chart Pertemuan 7–16, log progres.
- `docs/03-Instrumen-Pengujian-dan-Evaluasi.md` — Skenario uji fungsional, lembar uji usability (3+ pengguna), response time, conversion, dan uji keamanan.
- `docs/04-Kerangka-Laporan-Akhir.md` — Kerangka lengkap Laporan Akhir BAB I–VII + Lampiran & Pernyataan Integritas Akademik.
