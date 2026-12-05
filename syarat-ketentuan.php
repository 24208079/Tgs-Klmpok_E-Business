<?php
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'Ketentuan Penggunaan - Koperasi SMKS Kristen 1 Tomohon';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card" style="max-width:860px;margin:0 auto;">
    <h1 style="margin-top:0;color:var(--primary);">Ketentuan Penggunaan Sistem</h1>

    <h2>1. Status Sistem sebagai Simulasi Akademik</h2>
    <p>
        Aplikasi web ini merupakan sistem simulasi untuk tugas kelompok mata kuliah <strong>E-Business System</strong>.
        Website ini <strong>tidak digunakan untuk transaksi uang sungguhan</strong> dan tidak menggantikan sistem resmi sekolah.
    </p>

    <h2>2. Ketentuan Pemesanan &amp; Pembayaran Simulasi</h2>
    <ul>
        <li>Pembelian langsung di koperasi sekolah tetap tersedia dan dapat dicatat oleh pengelola melalui panel kasir admin.</li>
        <li>Metode <strong>Simulasi QRIS</strong> hanya menampilkan kode QR demonstrasi dan tombol simulasi hasil pembayaran (berhasil/gagal).</li>
        <li>Stok barang pada database berkurang otomatis hanya ketika status pembayaran tercatat <strong>berhasil</strong>.</li>
    </ul>

    <h2>3. Kewajiban Pengguna Demonstrasi</h2>
    <ul>
        <li>Menggunakan nama akun, skenario pembelian, dan data uji demonstrasi saja.</li>
        <li>Tidak menyalahgunakan formulir atau mencoba mengakses halaman admin tanpa hak akses yang sah.</li>
        <li>Menjaga etika penggunaan aset dan informasi selama demonstrasi maupun pengujian usability.</li>
    </ul>

    <p style="margin-top:20px;">
        <a href="kebijakan-privasi.php" class="btn btn-outline btn-sm">Baca Kebijakan Privasi</a>
        <a href="produk.php" class="btn btn-primary btn-sm">Kembali ke Katalog</a>
    </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
