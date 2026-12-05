# Dokumen Desain Sistem & Diagram
**Proyek:** Sistem Informasi E-Business Koperasi Sekolah SMKS Kristen 1 Tomohon

---

## 1. Analisis Kebutuhan

### A. Kebutuhan Fungsional
1. **Halaman Pembeli / Publik**
   - `FR-01`: Menampilkan informasi koperasi (jam operasional 08.00 s/d sekolah tutup) dan produk unggulan pada beranda (`index.php`).
   - `FR-02`: Menampilkan katalog produk dari database MySQL dengan fitur pencarian, filter kategori, dan status stok (`produk.php`, `detail-produk.php`).
   - `FR-03`: Mengelola keranjang belanja (tambah, ubah jumlah, hapus item, kosongkan) dengan validasi stok (`keranjang.php`).
   - `FR-04`: Melakukan autentikasi login, registrasi akun simulasi, atau masuk instan dengan Akun Demo Pembeli (`login.php`, `register.php`).
   - `FR-05`: Membuat pesanan saat checkout dengan pilihan metode **Tunai di Koperasi** atau **Simulasi QRIS** (`checkout.php`).
   - `FR-06`: Melakukan simulasi pembayaran (`menunggu`, `berhasil`, `gagal`), melihat riwayat pesanan, dan mencetak struk (`pembayaran.php`, `riwayat-pesanan.php`, `struk.php`).
2. **Halaman Admin / Pengelola Koperasi**
   - `FR-07`: Menampilkan dashboard ringkasan penjualan hari ini, jumlah transaksi, total produk, produk terlaris, dan peringatan stok menipis (`admin/dashboard.php`).
   - `FR-08`: Mengelola CRUD kategori dan produk (`admin/produk.php`, `admin/tambah-produk.php`, `admin/edit-produk.php`).
   - `FR-09`: Melakukan pemantauan stok harian dan pencatatan penyesuaian stok ke `stock_logs` (`admin/stok.php`).
   - `FR-10`: Mengelola transaksi pesanan, memperbarui status pesanan & pembayaran, serta mencatat penjualan langsung di meja kasir (`admin/transaksi.php`).
   - `FR-11`: Menghasilkan dan mencetak laporan penjualan harian / rentang tanggal untuk Kepala Sekolah (`admin/laporan.php`).

### B. Kebutuhan Nonfungsional
1. **Keamanan**: Password di-hash menggunakan `password_hash()`, query memakai PDO prepared statements, proteksi CSRF pada form `POST`, dan pembatasan akses halaman admin berbasis sesi.
2. **Privasi**: Minimisasi data (tanpa pengumpulan NIS, alamat, atau nomor telepon pribadi), dilengkapi halaman Kebijakan Privasi & Ketentuan Penggunaan.
3. **Kegunaan & Responsivitas**: Antarmuka responsif untuk layar desktop maupun perangkat mobile.
4. **Kinerja**: Waktu muat halaman di lingkungan lokal XAMPP diupayakan cepat (< 1 detik untuk halaman utama dan katalog).

---

## 2. Use Case Diagram

```mermaid
flowchart LR
    Pembeli["Pembeli (Siswa / Guru / Demo)"]
    Admin["Admin / Pengelola Koperasi"]

    UC1["Lihat Beranda & Katalog Produk"]
    UC2["Cari & Filter Produk"]
    UC3["Kelola Keranjang Belanja"]
    UC4["Login / Daftar Akun Simulasi"]
    UC5["Checkout & Pilih Metode Bayar"]
    UC6["Simulasi Pembayaran QRIS / Tunai"]
    UC7["Lihat Riwayat & Cetak Struk"]

    UC8["Login Admin"]
    UC9["Lihat Dashboard & Peringatan Stok"]
    UC10["Kelola CRUD Produk & Kategori"]
    UC11["Pemantauan & Penyesuaian Stok"]
    UC12["Catat Penjualan Kasir & Update Status"]
    UC13["Lihat & Cetak Laporan Harian"]

    Pembeli --> UC1
    Pembeli --> UC2
    Pembeli --> UC3
    Pembeli --> UC4
    Pembeli --> UC5
    Pembeli --> UC6
    Pembeli --> UC7

    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
```

---

## 3. Entity Relationship Diagram (ERD)

Database `koperasi_smks` terdiri dari **7 tabel** yang saling berelasi:

```mermaid
erDiagram
    users ||--o{ orders : "membuat"
    categories ||--o{ products : "mengelompokkan"
    orders ||--|{ order_items : "memiliki"
    products ||--o{ order_items : "tercatat_dalam"
    orders ||--|| payments : "dibayar_melalui"
    products ||--o{ stock_logs : "mencatat_perubahan"

    users {
        int id PK
        varchar nama
        varchar username UK
        varchar password
        enum role "admin, petugas, pembeli"
        timestamp created_at
    }

    categories {
        int id PK
        varchar nama_kategori
    }

    products {
        int id PK
        int category_id FK
        varchar nama_produk
        text deskripsi
        decimal harga
        int stok
        varchar gambar
        timestamp created_at
    }

    orders {
        int id PK
        int user_id FK
        timestamp tanggal_pesanan
        decimal total_harga
        enum status "menunggu, diproses, selesai, dibatalkan"
    }

    order_items {
        int id PK
        int order_id FK
        int product_id FK
        int jumlah
        decimal harga
        decimal subtotal
    }

    payments {
        int id PK
        int order_id FK
        enum metode "tunai, qris"
        enum status "menunggu, berhasil, gagal"
        decimal jumlah_bayar
        timestamp tanggal_bayar
    }

    stock_logs {
        int id PK
        int product_id FK
        int perubahan
        varchar keterangan
        timestamp tanggal
    }
```

---

## 4. Alur Transaksi & Sinkronisasi Pembayaran–Stok

```mermaid
sequenceDiagram
    actor B as Pembeli
    participant FE as Front-End PHP
    participant BE as Proses Back-End
    participant DB as MySQL koperasi_smks

    B->>FE: Pilih produk & masuk keranjang
    FE->>BE: POST proses/keranjang-proses.php
    BE->>DB: Cek stok produk tersedia
    DB-->>BE: Stok valid
    BE-->>FE: Simpan ke $_SESSION['cart']

    B->>FE: Checkout & pilih Tunai / QRIS
    FE->>BE: POST proses/transaksi-proses.php
    BE->>DB: BEGIN + SELECT FOR UPDATE stok
    BE->>DB: INSERT orders & order_items & payments (menunggu)
    DB-->>BE: COMMIT order_id
    BE-->>FE: Arahkan ke pembayaran.php

    B->>FE: Klik Simulasi Bayar Berhasil / Gagal
    FE->>BE: POST proses/pembayaran-proses.php
    alt Pembayaran Berhasil
        BE->>DB: Kurangi products.stok & INSERT stock_logs
        BE->>DB: Update payments=berhasil, orders=diproses/selesai
        BE-->>FE: Tampilkan sukses & tombol Cetak Struk
    else Pembayaran Gagal / Dibatalkan
        BE->>DB: Update payments=gagal, orders=dibatalkan
        BE-->>FE: Stok tidak berkurang
    end
```

---

## 5. Wireframe Tata Letak Antarmuka

### A. Halaman Beranda & Katalog (`index.php` / `produk.php`)
```text
+-------------------------------------------------------------------+
| [Logo] Koperasi Sekolah SMKS Kristen 1 Tomohon                    |
| Beranda | Katalog Produk | Keranjang (2) | Pesanan Saya | Masuk   |
+-------------------------------------------------------------------+
| HERO BANNER: Sistem Informasi E-Business Koperasi | Jam: 08.00    |
| [Jelajahi Katalog] [Lihat Keranjang]              | Tunai & QRIS  |
+-------------------------------------------------------------------+
| [Cari produk...] [Kategori v] [Status Stok v] [Filter]            |
+-------------------+-------------------+---------------------------+
| [Gambar Aqua]     | [Gambar Roti]     | [Gambar Voucher WiFi]     |
| Aqua 600ml        | Roti Cokelat      | Voucher WiFi              |
| Rp 4.000 | Stok 30| Rp 5.000 | Stok 15| Rp 5.000 | Stok 50        |
| [Detail] [+Keranj]| [Detail] [+Keranj]| [Detail] [+Keranj]        |
+-------------------+-------------------+---------------------------+
| Footer: Kebijakan Privasi | Ketentuan Penggunaan                  |
+-------------------------------------------------------------------+
```

### B. Halaman Dashboard Admin (`admin/dashboard.php`)
```text
+-------------------+-----------------------------------------------+
| ADMIN KOPERASI    | Dashboard Admin Koperasi  [+ Catat Penjualan] |
| ----------------- +-----------------------------------------------+
| - Dashboard       | [Pendapatan Hari Ini] [Transaksi] [Produk]    |
| - Manajemen Produk| [Stok Menipis (<=10)]                         |
| - Manajemen Stok  +-----------------------+-----------------------+
| - Transaksi/Kasir | Peringatan Stok Tipis | Produk Paling Laris   |
| - Laporan         +-----------------------+-----------------------+
| - Halaman Pembeli | Tabel Transaksi Terbaru                       |
+-------------------+-----------------------------------------------+
```
