# Instrumen Pengujian & Evaluasi Sistem
**Proyek:** Sistem Informasi E-Business Koperasi Sekolah SMKS Kristen 1 Tomohon

---

## 1. Pengujian Fungsionalitas

> *Petunjuk: Jalankan tiap skenario di browser (`http://localhost/koperasi-smks/`), catat hasil aktual, dan lampirkan screenshot.*

| Kode | Fitur / Skenario Uji | Langkah Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| `F-01` | Koneksi Database | Buka `cek-koneksi.php` | Muncul pesan koneksi berhasil | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-02` | Beranda & Katalog | Buka `index.php` dan `produk.php` | Daftar produk tampil dari MySQL lengkap dengan harga & stok | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-03` | Pencarian & Filter | Cari kata `"Aqua"` & filter kategori `Minuman` | Hanya produk yang cocok tampil | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-04` | Keranjang Belanja | Tambah produk dari `detail-produk.php`, ubah qty di `keranjang.php` | Jumlah dan subtotal berubah sesuai harga | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-05` | Login Akun Demo Pembeli | Klik tombol *Masuk Instan sebagai Pembeli Demo* di `login.php` | Berhasil masuk sebagai `Pembeli Demo` | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-06` | Checkout & Simulasi QRIS Berhasil | Checkout pilih `Simulasi QRIS`, lalu klik *Simulasikan Bayar Berhasil* | Status bayar `Berhasil`, pesanan `Diproses`, stok produk berkurang di DB & tercatat di `stock_logs` | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-07` | Simulasi QRIS Gagal | Checkout lalu klik *Simulasikan Bayar Gagal* | Status bayar `Gagal`, pesanan `Dibatalkan`, stok produk tetap utuh | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-08` | Dashboard & Stok Menipis Admin | Login admin lalu buka `admin/dashboard.php` | Menampilkan pendapatan hari ini, transaksi, total produk, dan produk stok &le; 10 | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-09` | CRUD Produk | Tambah produk baru di `admin/tambah-produk.php`, edit, dan hapus | Data tersimpan, berubah, dan terhapus di MySQL | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-10` | Penyesuaian Stok | Tambah stok `+5` di `admin/stok.php` | Stok produk bertambah dan tercatat di riwayat perubahan stok | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-11` | Kasir Penjualan Langsung | Catat pembelian langsung di `admin/transaksi.php#kasir` | Pesanan langsung berstatus `Selesai`, bayar `Berhasil`, stok berkurang | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |
| `F-12` | Laporan Penjualan Harian | Buka `admin/laporan.php` & klik *Cetak Laporan* | Total pendapatan, Tunai vs QRIS, produk terlaris, & pratinjau cetak tampil rapi | `[Sesuai / Catatan]` | `[Lulus/Gagal]` |

---

## 2. Pengujian Usability (Minimal 3 Pengguna Sukarela)

### Skenario Tugas untuk Pengguna Uji
Berikan tugas berikut kepada **minimal 3 pengguna uji sukarela** (tanpa menggunakan data pribadi asli):
1. **Tugas 1**: Cari produk minuman (`Aqua 600ml`) dan lihat detail serta sisa stoknya.
2. **Tugas 2**: Tambahkan minimal 2 produk ke keranjang, lalu ubah jumlah salah satu item.
3. **Tugas 3**: Masuk dengan Akun Demo Pembeli, lakukan checkout dengan **Simulasi QRIS**, selesaikan pembayaran simulasi, dan buka halaman struk.

### Tabel Hasil Uji Usability

| No | Inisial Pengguna Uji (Simulasi) | Peran Uji | Tugas 1–3 Selesai? | Waktu Penyelesaian | Kendala yang Ditemui | Masukan / Saran Perbaikan | Skor Kemudahan (1–5) |
|---|---|---|---|---|---|---|---|
| 1 | `Uji-1` | `[Siswa/Mahasiswa]` | `[Ya/Sebagian]` | `[... menit ... detik]` | `[Contoh: tidak ada / ...]` | `[...]` | `[1–5]` |
| 2 | `Uji-2` | `[Siswa/Mahasiswa]` | `[Ya/Sebagian]` | `[... menit ... detik]` | `[...]` | `[...]` | `[1–5]` |
| 3 | `Uji-3` | `[Guru/Rekan]` | `[Ya/Sebagian]` | `[... menit ... detik]` | `[...]` | `[...]` | `[1–5]` |

> **Catatan Keterbatasan**: Jelaskan secara jujur dalam laporan apabila jumlah pengguna uji terbatas (misalnya hanya 3–5 pengguna sukarela pada lingkungan uji lokal) dan jangan mengklaim hasil uji sebagai representasi seluruh warga sekolah.

---

## 3. Pengukuran *Response Time*

**Lingkungan Pengujian (Wajib Dijelaskan):**
- Perangkat: `[Contoh: Laptop RAM 8 GB, Windows 11]`
- Server Lokal: `XAMPP (Apache + MariaDB/MySQL, PHP 8.2.12)`
- Browser: `[Contoh: Google Chrome versi ..., DevTools tab Network (Disable cache)]`

| No | Halaman / Skenario | Pengukuran 1 (ms) | Pengukuran 2 (ms) | Pengukuran 3 (ms) | Rata-rata (ms) |
|---|---|---|---|---|---|
| 1 | Beranda (`index.php`) | `[...]` | `[...]` | `[...]` | `[...]` |
| 2 | Katalog & Pencarian (`produk.php?q=Aqua`) | `[...]` | `[...]` | `[...]` | `[...]` |
| 3 | Keranjang (`keranjang.php`) | `[...]` | `[...]` | `[...]` | `[...]` |
| 4 | Pembayaran QRIS (`pembayaran.php`) | `[...]` | `[...]` | `[...]` | `[...]` |
| 5 | Dashboard Admin (`admin/dashboard.php`) | `[...]` | `[...]` | `[...]` | `[...]` |
| 6 | Laporan Harian (`admin/laporan.php`) | `[...]` | `[...]` | `[...]` | `[...]` |

---

## 4. Indikator *Conversion* Sederhana

- **Definisi Alur Simulasi**: Pengguna membuka katalog (`produk.php`), menambahkan produk ke keranjang, melakukan checkout, dan menyelesaikan simulasi pembayaran hingga status **Berhasil**.
- **Rumus**:
  $$\text{Conversion Rate} = \frac{\text{Pembilang: Jumlah pengguna uji yang menyelesaikan pembayaran simulasi sampai status Berhasil}}{\text{Penyebut: Total pengguna uji yang memulai alur belanja dari katalog}} \times 100\%$$
- **Hasil Pengisian Kelompok**:
  - Pembilang: `[Contoh: 3 pengguna]`
  - Penyebut: `[Contoh: 3 pengguna]`
  - Conversion Rate: `[Contoh: 100%]` (atau catat rasio sebenarnya bila ada pengguna yang gagal/berhenti).

---

## 5. Pengujian Keamanan Dasar

| Kode | Skenario Uji Keamanan | Cara Menguji | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| `S-01` | Akses Admin Tanpa Login | Buka langsung `admin/dashboard.php` di jendela *Incognito* | Dialihkan ke `login.php` dengan pesan peringatan | `[Sesuai]` | `[Lulus/Gagal]` |
| `S-02` | Pembatasan Hak Akses Pembeli | Login sebagai `pembeli_demo`, lalu buka `admin/dashboard.php` | Akses ditolak & dialihkan ke `index.php` | `[Sesuai]` | `[Lulus/Gagal]` |
| `S-03` | Password Hashing | Periksa kolom `password` di tabel `users` via phpMyAdmin | Tersimpan sebagai hash `$2y$...`, bukan teks biasa | `[Sesuai]` | `[Lulus/Gagal]` |
| `S-04` | Validasi Stok Server | Coba pesan jumlah melebihi stok yang tersedia | Server menolak pesanan / menyesuaikan ke stok maksimum | `[Sesuai]` | `[Lulus/Gagal]` |
| `S-05` | Proteksi CSRF & Prepared Statements | Kirim `POST` tanpa `csrf_token` valid / masukkan karakter `' OR 1=1--` di kotak cari | Request tanpa CSRF ditolak; pencarian SQL tidak error dan tidak membocorkan data | `[Sesuai]` | `[Lulus/Gagal]` |
