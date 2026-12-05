# Dokumen Manajemen Proyek & Gantt Chart
**Proyek:** Sistem Informasi E-Business Koperasi Sekolah SMKS Kristen 1 Tomohon

---

## 1. Daftar Anggota & Pembagian Tugas (Template)

> *Silakan isi nama dan NIM/NPM anggota kelompok Anda (4–5 mahasiswa) sesuai kontribusi masing-masing.*

| No | Nama Mahasiswa | NIM | Peran Utama | Tanggung Jawab Spesifik |
|---|---|---|---|---|
| 1 | `[Sevan A. Rumondor]` | `[24208077]` | Koordinator / Analis | Wawancara koperasi, analisis kebutuhan, timeline, penyusunan laporan akhir |
| 2 | `[Yemima M. Dalita]` | `[24208079]` | Front-End / UI-UX | Wireframe, `css/style.css`, responsivitas halaman pembeli & admin, aset SVG |
| 3 | `[Griseldis C. Madira]` | `[24208011]` | Back-End & Keamanan | PHP, autentikasi (`login.php`, `register.php`), CSRF, validasi server, session |
| 4 | `[Revanda Kantohe]` | `[24208066]` | Database | Desain 7 tabel MySQL (`koperasi.sql`), relasi PK/FK, query laporan & `stock_logs` |
| 5 | `[Rafael Sengekey]` | `[24208027]` | Integrasi & Pengujian | Simulasi QRIS, sinkronisasi stok, uji fungsional, usability 3 pengguna, video demo |

---

## 2. Daftar Pekerjaan (*Task Breakdown*)

1. **Inisiasi & Analisis (Pertemuan 7)**
   - Observasi dan wawancara pengelola koperasi SMKS Kristen 1 Tomohon.
   - Perumusan masalah, ruang lingkup, wireframe, dan struktur folder `koperasi-smks/`.
2. **Desain Database & Back-End Dasar (Pertemuan 9–10)**
   - Pembuatan database `koperasi_smks` (7 tabel) dan data simulasi awal.
   - Koneksi PDO (`config/database.php`), halaman beranda, katalog, detail produk, dan keranjang.
3. **Autentikasi, Hak Akses, & Keamanan (Pertemuan 11)**
   - Password hashing, login/register/akun demo, session guard untuk `admin/`, CSRF token, dan validasi input server.
4. **Simulasi Pembayaran & Manajemen Admin (Pertemuan 12)**
   - Checkout (`checkout.php`), simulasi pembayaran Tunai & QRIS (`pembayaran.php`), sinkronisasi stok otomatis, CRUD produk/stok, kasir langsung, dan laporan kepala sekolah.
5. **Manajemen Proyek, Etika, & Privasi (Pertemuan 13–14)**
   - Pembaruan Gantt Chart, catatan progres, halaman `kebijakan-privasi.php` & `syarat-ketentuan.php`, pembersihan kredensial publik (`buat-admin.php`, `.gitignore`).
6. **Pengujian, Evaluasi, & Finalisasi (Pertemuan 15–16)**
   - Pengujian fungsionalitas, usability (minimal 3 pengguna), response time, conversion, perbaikan bug, video demo (maks 10 menit), laporan akhir, dan presentasi.

---

## 3. Gantt Chart Pelaksanaan (Pertemuan 7–16)

| Aktivitas / Tahapan | P7 | P8 (UTS) | P9 | P10 | P11 | P12 | P13 | P14 | P15 | P16 |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| Observasi, Analisis & Wireframe | ██ | | | | | | | | | |
| Evaluasi UTS | | ██ | | | | | | | | |
| Desain Database MySQL & Seed Data | | | ██ | | | | | | | |
| Front-End Katalog, Detail & Keranjang | | | ██ | ██ | | | | | | |
| Integrasi Front-End – Back-End – DB | | | | ██ | | | | | | |
| Autentikasi, Hashing, CSRF & Hak Akses | | | | | ██ | | | | | |
| Checkout, Simulasi QRIS & Sinkron Stok | | | | | | ██ | | | | |
| Panel Admin, Kasir & Laporan Harian | | | | | | ██ | ██ | | | |
| Update Gantt Chart & Dokumentasi Proyek | | | | | | | ██ | | | |
| Kebijakan Privasi & Pemeriksaan Etika | | | | | | | | ██ | | |
| Uji Fungsional, Usability, Response & Conversion | | | | | | | | | ██ | |
| Video Demo, Laporan Akhir & Presentasi | | | | | | | | | | ██ |

```mermaid
flowchart LR
    P7["P7: Analisis & Wireframe"] --> P8["P8: UTS"]
    P8 --> P9["P9: Database & Katalog"]
    P9 --> P10["P10: Integrasi Keranjang & DB"]
    P10 --> P11["P11: Auth, RBAC & Keamanan"]
    P11 --> P12["P12: Simulasi QRIS & Admin"]
    P12 --> P13["P13: Laporan & Manajemen Proyek"]
    P13 --> P14["P14: Privasi & Etika"]
    P14 --> P15["P15: Pengujian & Evaluasi"]
    P15 --> P16["P16: Demo & Presentasi Akhir"]
```

---

## 4. Catatan Progres & Kendala (Log Berkala)

| Tanggal / Pertemuan | Progres yang Dicapai | Kendala yang Ditemui | Solusi / Tindak Lanjut | Penanggung Jawab |
|---|---|---|---|---|
| Pertemuan 7 | Wawancara pengelola koperasi & struktur folder | Penyesuaian proses manual ke alur digital | Menyediakan mode kasir langsung & pemesanan online | `[Nama]` |
| Pertemuan 9–10 | Database `koperasi_smks`, koneksi PDO, katalog & keranjang | Sinkronisasi tampilan gambar produk | Menggunakan aset SVG lokal di folder `images/` | `[Nama]` |
| Pertemuan 11 | Login, hash password, RBAC admin, & CSRF | File `buat-admin.php` sebelumnya berisi password statis | Diubah menjadi form setup satu kali yang otomatis terkunci | `[Nama]` |
| Pertemuan 12 | Simulasi QRIS, sinkron stok otomatis, & laporan harian | Pencegahan stok minus saat transaksi bersamaan | Menggunakan transaksi SQL (`BEGIN` + `SELECT ... FOR UPDATE`) | `[Nama]` |
| Pertemuan 14–15 | Kebijakan privasi & pengujian sistem | `[Catat kendala saat uji bersama 3 pengguna]` | `[Catat perbaikan yang dilakukan]` | `[Nama]` |
