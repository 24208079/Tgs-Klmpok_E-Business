# Kerangka Laporan Akhir Kelompok
**Judul Proyek:** Pengembangan Sistem Informasi E-Business Koperasi Sekolah SMKS Kristen 1 Tomohon Berbasis Web

> *Catatan Penulisan: Mengikuti Instruksi Tugas Kelompok, laporan akhir ditulis 12–20 halaman (tidak termasuk lampiran). Bagian bertanda `[Lengkapi Kelompok]` diisi dengan data anggota, tangkapan layar, serta hasil pengukuran pengujian nyata kelompok Anda.*

---

## Halaman Sampul & Identitas Kelompok
- **Mata Kuliah:** E-Business System
- **Program Studi:** Pendidikan Teknologi Informasi dan Komunikasi
- **Objek Proyek:** Koperasi Sekolah SMKS Kristen 1 Tomohon
- **Anggota Kelompok:**
  1. `[Sevan A. Rumondor]` — `[24208077]` — `[Peran]`
  2. `[Yemima M. Dalita]` — `[24208079]` — `[Peran]`
  3. `[Griseldis C. Madira]` — `[24208011]` — `[Peran]`
  4. `[Revanda kantohe]` — `[24208066]` — `[Peran]`
  5. `[Rafael Sengkey]` — `[24208027]` — `[Peran]`
- **Tautan Repositori Source Code:** `[URL GitHub / Google Drive]`
- **Tautan Video Demonstrasi (maks. 10 menit):** `[URL Video]`

---

## BAB I — PENDAHULUAN
### 1.1 Latar Belakang
- Peran koperasi sekolah sebagai unit usaha layanan warga sekolah (siswa, guru, dan perangkat sekolah) di SMKS Kristen 1 Tomohon.
- Kondisi operasional berdasarkan hasil wawancara: dikelola pihak sekolah, buka pukul 08.00 WITA hingga sekolah tutup, menjual kebutuhan harian seperti air mineral Aqua, roti, Oreo, Superstar, dan voucher WiFi sekolah, dengan minuman dan air mineral sebagai produk terlaris.
- Tantangan pencatatan: transaksi masih dicatat di buku manual, pengecekan stok dilakukan langsung 2–3 kali sehari, dan rekap laporan harian kepada kepala sekolah masih disusun manual.

### 1.2 Identifikasi Masalah
1. Pencatatan penjualan harian masih menggunakan buku manual.
2. Pemantauan ketersediaan stok barang belum terintegrasi dengan transaksi penjualan.
3. Rekapitulasi laporan penjualan harian ke kepala sekolah memerlukan waktu rekap ulang.
4. Belum tersedia sistem pencatatan transaksi dan simulasi pembayaran digital (QRIS) yang terpadu.

### 1.3 Tujuan Proyek
1. Menganalisis alur layanan dan kebutuhan sistem koperasi sekolah SMKS Kristen 1 Tomohon.
2. Membangun aplikasi web terintegrasi (*front-end*, *back-end*, dan database MySQL) untuk pengelolaan produk, stok, transaksi, dan laporan.
3. Menerapkan autentikasi, hashing password, prepared statements, validasi server, serta prinsip privasi data.
4. Mengimplementasikan simulasi pembayaran digital (QRIS) dan pembayaran tunai yang tersinkronisasi dengan stok barang.
5. Menguji fungsionalitas, *usability*, *response time*, *conversion*, dan keamanan dasar.

### 1.4 Manfaat & Ruang Lingkup
- **Manfaat:** Mempercepat pencatatan transaksi, meminimalkan kesalahan hitung stok, serta menyediakan laporan harian siap cetak untuk kepala sekolah.
- **Ruang Lingkup:** Sistem mencakup halaman pembeli (beranda, katalog, detail produk, keranjang, checkout, simulasi pembayaran, riwayat, struk) dan halaman admin/pengelola (dashboard, CRUD produk/kategori, manajemen stok, kasir langsung, manajemen transaksi, dan laporan penjualan). Seluruh transaksi menggunakan data demonstrasi dan bukan transaksi uang sungguhan.

---

## BAB II — ANALISIS KEBUTUHAN
### 2.1 Konteks Sekolah & Izin Observasi
- Deskripsi unit usaha Koperasi Sekolah SMKS Kristen 1 Tomohon serta penjelasan izin observasi dan wawancara terbatas dengan pihak pengelola.

### 2.2 Pengguna Sasaran & Proses Bisnis
- **Pembeli (Siswa, Guru, Perangkat Sekolah / Akun Demo):** Melihat katalog, menambah ke keranjang, memilih metode pembayaran (Tunai atau Simulasi QRIS), dan melihat struk.
- **Admin / Pengelola Koperasi:** Memantau stok menipis, mengelola produk/kategori, mencatat pembelian langsung di meja koperasi (kasir), memverifikasi status pembayaran, dan mencetak laporan harian untuk kepala sekolah.

### 2.3 Kebutuhan Fungsional & Nonfungsional
- Rujuk daftar `FR-01` s/d `FR-11` dan kebutuhan nonfungsional pada [01-Desain-Sistem-dan-Diagram.md](file:///C:/xampp/htdocs/koperasi-smks/docs/01-Desain-Sistem-dan-Diagram.md).

---

## BAB III — PERANCANGAN SISTEM
### 3.1 Arsitektur Sistem
- Penjelasan arsitektur tiga lapis (*Front-End HTML/CSS/JS*, *Back-End PHP*, *Database MySQL via PDO*).

### 3.2 Use Case Diagram
- Masukkan Use Case Diagram dari `docs/01-Desain-Sistem-dan-Diagram.md` beserta penjelasan tiap aktor dan use case.

### 3.3 Perancangan Basis Data (ERD)
- Masukkan ERD 7 tabel (`users`, `categories`, `products`, `orders`, `order_items`, `payments`, `stock_logs`) dan kamus data kolom PK/FK.

### 3.4 Alur Transaksi & Rancangan UI/UX
- Masukkan diagram alur transaksi (checkout &rarr; `payments` menunggu &rarr; simulasi QRIS/Tunai &rarr; pengurangan stok & `stock_logs`) serta wireframe/mockup antarmuka desktop & mobile.

---

## BAB IV — IMPLEMENTASI SISTEM
### 4.1 Implementasi Front-End
- Penjelasan struktur halaman pembeli (`index.php`, `produk.php`, `detail-produk.php`, `keranjang.php`, `checkout.php`, `pembayaran.php`, `struk.php`), CSS responsif (`css/style.css`), dan interaksi JavaScript (`js/script.js`).
- `[Lampirkan screenshot tampilan desktop & mobile]`

### 4.2 Implementasi Back-End & Database
- Struktur folder proyek, koneksi PDO (`config/database.php`), ekspor SQL (`database/koperasi.sql`), serta modul admin (`admin/dashboard.php`, `admin/produk.php`, `admin/stok.php`, `admin/transaksi.php`, `admin/laporan.php`).

### 4.3 Integrasi Front-End, Back-End, & Database
- Penjelasan alur pengiriman form ke `proses/*.php`, pengolahan query PDO, dan tampilan respons/flash message kembali ke antarmuka.

### 4.4 Implementasi Keamanan & Autentikasi
- Hashing password (`password_hash` / `password_verify`), *PDO Prepared Statements*, validasi sisi server, proteksi CSRF (`csrf_field()` / `verify_csrf()`), pengamanan setup awal (`buat-admin.php`), serta RBAC berbasis session (`require_admin()`).

### 4.5 Implementasi Simulasi Pembayaran Digital
- Pilihan pembayaran **Tunai** dan **Simulasi QRIS**, pengelolaan status (`menunggu`, `berhasil`, `gagal`), serta fungsi `sync_order_and_payment()` di `includes/init.php` yang menjamin stok berkurang atomik (`SELECT ... FOR UPDATE`) saat pembayaran berhasil dan pulih saat dibatalkan.

---

## BAB V — PENGUJIAN DAN EVALUASI
*(Gunakan instrumen pada [03-Instrumen-Pengujian-dan-Evaluasi.md](file:///C:/xampp/htdocs/koperasi-smks/docs/03-Instrumen-Pengujian-dan-Evaluasi.md))*
### 5.1 Pengujian Fungsionalitas
- `[Masukkan tabel F-01 s/d F-12 beserta hasil aktual & screenshot]`
### 5.2 Pengujian Usability (Minimal 3 Pengguna Sukarela)
- `[Masukkan hasil uji tugas 3 pengguna, waktu, kendala, masukan, & keterbatasan jumlah responden]`
### 5.3 Pengukuran Response Time
- `[Masukkan tabel waktu muat halaman & spesifikasi lingkungan uji XAMPP]`
### 5.4 Indikator Conversion Sederhana
- `[Masukkan pembilang, penyebut, dan persentase conversion simulasi]`
### 5.5 Pengujian Keamanan Dasar & Perbaikan
- `[Masukkan tabel uji S-01 s/d S-05 serta perbaikan yang dilakukan setelah evaluasi]`

---

## BAB VI — MANAJEMEN PROYEK DAN ETIKA
### 6.1 Pembagian Tugas & Gantt Chart
- `[Salin tabel anggota, pembagian peran, Gantt Chart Pertemuan 7–16, dan catatan progres dari docs/02-Manajemen-Proyek-dan-Gantt-Chart.md]`
### 6.2 Kebijakan Privasi & Ketentuan Penggunaan
- Penjelasan implementasi `kebijakan-privasi.php` & `syarat-ketentuan.php`, minimisasi data (tanpa NIS/alamat/no. HP), serta penggunaan aset SVG lokal bebas hak cipta.
### 6.3 Keterbatasan Sistem, Refleksi, & Integritas Akademik
- **Keterbatasan:** Pembayaran QRIS masih berupa simulasi lokal; pengujian dilakukan pada server lokal XAMPP dengan jumlah pengguna uji terbatas.
- **Pernyataan Integritas Akademik:**
  - Seluruh anggota menyatakan kontribusi masing-masing secara jujur.
  - Deklarasi penggunaan pustaka/perangkat lunak/bantuan AI: proyek dikembangkan menggunakan PHP native + PDO, CSS/JS native, XAMPP/MariaDB, dan bantuan asisten pemrograman AI untuk penyusunan struktur kode serta dokumentasi, yang seluruhnya telah dipahami, diuji, dan diverifikasi oleh kelompok.

---

## BAB VII — PENUTUP
### 7.1 Kesimpulan
- Sistem Informasi E-Business Koperasi Sekolah SMKS Kristen 1 Tomohon berhasil mengintegrasikan katalog produk, manajemen stok, pencatatan transaksi (online simulasi maupun kasir langsung), simulasi pembayaran Tunai & QRIS, keamanan dasar, dan laporan penjualan harian siap cetak.
### 7.2 Saran Pengembangan
- Integrasi payment gateway sandbox resmi (bila diizinkan sekolah/dosen), notifikasi stok menipis otomatis melalui dashboard/email pengelola, dan pengujian lebih luas dengan warga sekolah secara langsung.

---

## LAMPIRAN
1. Tautan repositori source code & struktur folder proyek.
2. File ekspor database `database/koperasi.sql`.
3. Screenshot seluruh halaman pembeli & admin (desktop dan mobile).
4. Lembar instrumen & bukti pengujian usability (3+ pengguna), response time, dan keamanan.
5. Bukti kontribusi tiap anggota kelompok (riwayat commit Git / catatan log kerja).
