# Sistem Informasi E-Business Koperasi Sekolah SMKS Kristen 1 Tomohon

Proyek Tugas Kelompok Mata Kuliah **E-Business System** (Program Studi Pendidikan Teknologi Informasi dan Komunikasi) untuk mendigitalkan layanan unit usaha **Koperasi Sekolah SMKS Kristen 1 Tomohon** menggunakan **HTML, CSS, JavaScript, PHP 8+, dan MySQL**.

> **Catatan Etika & Simulasi:** Sistem ini adalah prototipe pembelajaran akademik. Pembayaran digital (QRIS) dan transaksi bersifat **simulasi**, bukan transaksi uang sungguhan, tidak menggantikan sistem resmi sekolah, dan tidak mengumpulkan data pribadi sensitif siswa, guru, maupun perangkat sekolah.

---

## 1. Latar Belakang & Hasil Observasi Koperasi

| Aspek | Kondisi Hasil Wawancara | Solusi Digital di Website |
|---|---|---|
| Pengelola | Pihak sekolah / pengurus koperasi | Panel admin berbasis peran (`admin`/`petugas`) |
| Pembeli | Siswa, guru, perangkat sekolah | Katalog produk publik + akun demo / registrasi simulasi |
| Jam Operasional | 08.00 WITA sampai sekolah tutup | Ditampilkan di halaman Beranda & Footer |
| Produk | Aqua, roti, voucher WiFi, Oreo, Superstar, dll. | Katalog dinamis terhubung ke tabel `products` & `categories` |
| Produk Terlaris | Minuman dan air mineral | Rekap produk terlaris di Dashboard & Laporan |
| Pencatatan & Stok | Buku manual & cek fisik 2–3 kali sehari | Pencatatan transaksi digital, `stock_logs`, dan peringatan stok menipis |
| Pembelian | Datang langsung ke koperasi | Pemesanan online simulasi & fitur **Kasir Langsung** di panel admin |
| Pembayaran | Tunai dan QRIS | Pilihan Tunai & Simulasi QRIS (`menunggu`, `berhasil`, `gagal`) |
| Laporan | Laporan harian kepada Kepala Sekolah | Halaman Laporan Penjualan harian siap cetak (`admin/laporan.php`) |

---

## 2. Teknologi & Alur Arsitektur

- **Front-End**: HTML5, CSS3 (`css/style.css`), JavaScript (`js/script.js`), SVG aset lokal (`images/`), serta prototipe mandiri `koperasi.html`.
- **Back-End**: **PHP 8.0+** (`includes/init.php`, halaman pembeli, panel `admin/`, handler `proses/`).
- **Database**: MySQL / MariaDB (`koperasi_smks`) dengan 7 tabel relasional melalui **PDO Prepared Statements** (`ATTR_EMULATE_PREPARES => false`).
- **Server Lokal**: XAMPP (Apache + MySQL / MariaDB).

### Alur Data Front-End &rarr; Back-End &rarr; Database
1. **Katalog**: `produk.php` membaca tabel `products` dan `categories` melalui PDO.
2. **Keranjang**: `proses/keranjang-proses.php` memvalidasi CSRF, whitelist redirect internal, dan stok di database sebelum menyimpan item ke `$_SESSION['cart']`.
3. **Checkout**: `proses/transaksi-proses.php` membuka transaksi database (`beginTransaction()`), mengunci baris stok (`FOR UPDATE`), lalu menyimpan ke `orders`, `order_items`, dan `payments` dengan status awal `menunggu`.
4. **Simulasi Pembayaran & Sinkronisasi Stok**: `proses/pembayaran-proses.php` memanggil `sync_order_and_payment(..., true)` di `includes/init.php` agar aman dari klik ganda serentak. Stok dikurangi otomatis dan dicatat di `stock_logs` hanya ketika pembayaran berubah menjadi `berhasil`, serta dikembalikan otomatis jika pesanan yang sudah `berhasil` dibatalkan oleh admin.

---

## 3. Struktur Folder Proyek

```text
koperasi-smks/
├── index.php                     # Aplikasi utama PHP + MySQL (Beranda & produk unggulan)
├── koperasi.html                 # Prototipe front-end mandiri (HTML/CSS/JS + localStorage, tanpa XAMPP)
├── produk.php                    # Katalog produk, pencarian, filter kategori/stok
├── detail-produk.php             # Detail produk & tambah keranjang
├── keranjang.php                 # Keranjang belanja
├── checkout.php                  # Ringkasan pesanan & pilih metode bayar
├── pembayaran.php                # Simulasi QRIS & konfirmasi tunai (dilindungi anti-IDOR)
├── struk.php                     # Struk transaksi siap cetak (dilindungi anti-IDOR)
├── riwayat-pesanan.php           # Riwayat pesanan pembeli
├── login.php                     # Login & masuk instan Akun Demo Pembeli
├── register.php                  # Registrasi akun simulasi pembeli (minimisasi data)
├── logout.php                    # Keluar & hapus sesi
├── kebijakan-privasi.php         # Kebijakan privasi & minimisasi data
├── syarat-ketentuan.php          # Ketentuan penggunaan sistem simulasi
├── buat-admin.php                # [LOKAL SAJA] Setup admin awal (terkunci otomatis, wajib dihapus saat deploy)
├── cek-koneksi.php               # [LOKAL SAJA] Uji koneksi database (wajib dihapus saat deploy)
├── admin/
│   ├── dashboard.php             # Ringkasan penjualan, transaksi, & peringatan stok menipis
│   ├── produk.php                # CRUD produk & CRUD kategori lengkap (tambah, edit, hapus)
│   ├── tambah-produk.php         # Form tambah produk + unggah gambar
│   ├── edit-produk.php           # Form edit produk
│   ├── stok.php                  # Monitoring stok & riwayat stock_logs
│   ├── transaksi.php             # Manajemen status transaksi & kasir langsung
│   └── laporan.php               # Laporan penjualan harian & cetak untuk Kepala Sekolah
├── config/
│   ├── database.example.php      # Template konfigurasi PDO aman (placeholder tanpa kredensial asli)
│   └── database.php              # Konfigurasi lokal (DIABAIKAN oleh .gitignore)
├── includes/
│   ├── init.php                  # Guard akses langsung, APP_SCHOOL_NAME, session, PDO, CSRF, sync stok/bayar
│   ├── header.php / footer.php
│   └── admin-header.php / admin-footer.php
├── proses/
│   ├── login-proses.php
│   ├── keranjang-proses.php
│   ├── transaksi-proses.php
│   ├── pembayaran-proses.php
│   └── produk-proses.php
├── css/style.css                 # Stylesheet responsif (desktop hingga mobile 375px)
├── js/script.js                  # Toggle navigasi mobile pembeli & admin, konfirmasi, cetak
├── images/                       # Aset vektor lokal (logo.svg, aqua.svg, roti.svg, oreo.svg, superstar.svg, voucher-wifi.svg, default-produk.svg)
├── database/
│   ├── koperasi.sql              # Skema 7 tabel & data awal untuk XAMPP / MySQL lokal
│   └── koperasi-hosting.sql      # Skema 7 tabel & data awal untuk shared hosting
├── docs/                         # Dokumentasi desain, Gantt chart, instrumen uji, & kerangka laporan
└── .gitignore                    # Mengecualikan config/database.php, buat-admin.php, cek-koneksi.php, log & unggahan uji
```

---

## 4. Perbedaan File Database SQL

Kedua file SQL di folder `database/` memiliki struktur **7 tabel** yang identik (`users`, `categories`, `products`, `orders`, `order_items`, `payments`, `stock_logs`), lengkap dengan foreign key, indeks `UNIQUE` pada `users.username` dan `payments.order_id`, serta hanya memuat data awal akun simulasi dengan password ter-hash (`$2y$...`).

| File SQL | Penggunaan | Perbedaan Utama |
|---|---|---|
| `database/koperasi.sql` | **XAMPP / MySQL Lokal** | Menyertakan `CREATE DATABASE IF NOT EXISTS koperasi_smks` dan `USE koperasi_smks` sehingga dapat langsung diimpor di phpMyAdmin lokal. |
| `database/koperasi-hosting.sql` | **Shared Hosting (cPanel / InfinityFree / dsb.)** | Tidak menyertakan `CREATE DATABASE` dan `USE` karena database pada hosting dibuat lewat panel penyedia dengan prefix khusus; pilih database target terlebih dahulu lalu impor file ini. |

---

## 5. Cara Instalasi & Menjalankan

### A. Pratinjau Cepat Tanpa Server (`koperasi.html`)
Untuk meninjau antarmuka Pembeli dan Panel Admin tanpa menjalankan PHP/XAMPP, cukup klik ganda atau buka file `koperasi.html` langsung di browser modern. Seluruh data simulasi tersimpan lokal di `localStorage` dan dapat dikembalikan ke kondisi awal melalui tombol **Reset Data Demo**.

### B. Instalasi Aplikasi Utama PHP + MySQL di Lokal (XAMPP)
**Prasyarat:** **PHP 8.0+**, MySQL / MariaDB (misalnya XAMPP), dan browser modern.

1. Salin folder `koperasi-smks` ke `C:\xampp\htdocs\koperasi-smks`.
2. Jalankan layanan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Impor file **`database/koperasi.sql`** melalui **phpMyAdmin** (`http://localhost/phpmyadmin`) atau CLI MySQL. *(Jika deploy ke hosting, buat database di panel hosting lalu impor **`database/koperasi-hosting.sql`**).*
4. Salin `config/database.example.php` menjadi **`config/database.php`**, lalu sesuaikan `$host`, `$dbname`, `$username`, dan `$password` (untuk default XAMPP lokal: `$host = 'localhost'`, `$dbname = 'koperasi_smks'`, `$username = 'root'`, `$password = ''`).
5. *(Opsional lokal)* Uji koneksi melalui `http://localhost/koperasi-smks/cek-koneksi.php`.
6. *(Opsional lokal)* Apabila database belum memiliki akun admin, buka `http://localhost/koperasi-smks/buat-admin.php` untuk membuat administrator pertama. File ini otomatis menolak akses (`HTTP 403`) begitu akun admin sudah ada di tabel `users`.
7. Buka aplikasi utama di **`http://localhost/koperasi-smks/index.php`**.

---

## 6. Daftar Akun Demo Simulasi

### Pada Aplikasi Utama PHP + MySQL (`index.php`)
- **Pembeli Demo (`pembeli_demo`)**: Klik tombol **Masuk Instan sebagai Pembeli Demo** pada halaman `login.php` (atau daftarkan akun simulasi baru melalui `register.php` tanpa memasukkan NIS, alamat, atau nomor telepon).
- **Administrator (`admin`)**: Tersedia pada data awal `database/koperasi.sql` dan `database/koperasi-hosting.sql` dengan password yang sudah di-hash (`$2y$...`). Jika ingin menetapkan kredensial admin sendiri pada instalasi bersih, kosongkan akun admin terlebih dahulu lalu gunakan `buat-admin.php` secara lokal.

### Pada Prototipe Front-End Mandiri (`koperasi.html`)
- **Pembeli Demo**: Tombol **Masuk sebagai Pembeli Demo** (atau kredensial simulasi `pembeli_demo` / `demo123`).
- **Admin Demo**: Tombol **Masuk sebagai Admin Demo** (atau kredensial simulasi `admin` / `admin123`).

---

## 7. Peringatan Keamanan Sebelum Deploy & Publikasi

> **PERINGATAN PENTING:**
> 1. **HAPUS `buat-admin.php` dan `cek-koneksi.php`** sebelum mengunggah aplikasi ke server hosting atau memublikasikan proyek. Kedua file ini hanya untuk persiapan & diagnostik lokal dan sudah dimasukkan ke `.gitignore`.
> 2. **JANGAN PERNAH mengunggah `config/database.php`** maupun file `.env` yang berisi kredensial database asli ke repositori Git publik. Pastikan `.gitignore` aktif dan hanya `config/database.example.php` (tanpa password asli) yang dibagikan di repositori.
> 3. **Gunakan HTTPS di hosting produksi** agar atribut cookie sesi `secure` aktif otomatis bersama `httponly` dan `samesite=Lax`.

### Ringkasan Mekanisme Keamanan & Privasi
- **Guard Akses Langsung**: Seluruh file di `includes/` dan template `config/database.example.php` menolak akses langsung dari browser (`HTTP 403`).
- **Password Hashing**: `password_hash(..., PASSWORD_DEFAULT)` dan `password_verify()`.
- **Prepared Statements**: Seluruh query memakai PDO prepared statements dengan `PDO::ATTR_EMULATE_PREPARES => false`.
- **CSRF & Whitelist Redirect**: Token CSRF (`csrf_field()` / `verify_csrf()`) pada setiap form `POST`, serta whitelist redirect pada `keranjang-proses.php`, `login-proses.php`, dan `register.php`.
- **RBAC & Anti-IDOR**: Pembatasan folder `admin/` hanya untuk peran `admin`/`petugas`, serta validasi kepemilikan pesanan pada `pembayaran.php` dan `struk.php`.
- **Privasi Data**: Tidak menyimpan data pribadi sensitif siswa/guru; dilengkapi `kebijakan-privasi.php` dan `syarat-ketentuan.php`.

---

## 8. Dokumentasi Akademik Tambahan (`docs/`)

- `docs/01-Desain-Sistem-dan-Diagram.md` — Analisis kebutuhan, Use Case, ERD 7 tabel, Alur Transaksi, Wireframe.
- `docs/02-Manajemen-Proyek-dan-Gantt-Chart.md` — Pembagian peran, task breakdown, Gantt Chart Pertemuan 7–16, log progres.
- `docs/03-Instrumen-Pengujian-dan-Evaluasi.md` — Skenario uji fungsional, lembar uji usability (3+ pengguna), response time, conversion, dan uji keamanan.
- `docs/04-Kerangka-Laporan-Akhir.md` — Kerangka lengkap Laporan Akhir BAB I–VII + Lampiran & Pernyataan Integritas Akademik.
