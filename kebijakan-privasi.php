<?php
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'Kebijakan Privasi - Koperasi SMKS Kristen 1 Tomohon';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card" style="max-width:860px;margin:0 auto;">
    <h1 style="margin-top:0;color:var(--primary);">Kebijakan Privasi &amp; Perlindungan Data</h1>
    <p style="color:var(--muted);">
        Terakhir diperbarui: <?= date('d/m/Y') ?> • Proyek Mata Kuliah E-Business System
    </p>

    <h2>1. Ruang Lingkup &amp; Tujuan Sistem</h2>
    <p>
        Website <strong>Sistem Informasi E-Business Koperasi Sekolah SMKS Kristen 1 Tomohon</strong> dikembangkan
        sebagai prototipe pembelajaran akademik untuk mendigitalkan pengelolaan produk, pemantauan stok,
        pencatatan transaksi penjualan, simulasi pembayaran digital (QRIS/Tunai), dan laporan penjualan harian.
    </p>

    <h2>2. Data yang Dikumpulkan dalam Simulasi</h2>
    <p>Sistem menerapkan prinsip <strong>minimisasi data</strong> dan hanya menyimpan data demonstrasi yang diperlukan:</p>
    <ul>
        <li><strong>Akun Pengguna Simulasi:</strong> nama tampilan fiktif/simulasi, username, kata sandi terenkripsi (<code>password_hash</code>), dan peran (<code>pembeli</code>/<code>admin</code>).</li>
        <li><strong>Data Transaksi Simulasi:</strong> daftar produk yang dipesan, jumlah, total nominal, metode pembayaran (Tunai/Simulasi QRIS), dan status pesanan.</li>
    </ul>

    <h2>3. Larangan Pengumpulan Data Pribadi Sensitif</h2>
    <p>
        Sesuai ketentuan observasi dan etika akademik, sistem ini <strong>tidak</strong> mengumpulkan dan melarang pengisian
        data pribadi siswa, guru, atau orang tua seperti NIS/NIP, nilai akademik, data kehadiran, alamat rumah,
        nomor telepon pribadi, maupun informasi sensitif lainnya.
    </p>

    <h2>4. Keamanan Akses &amp; Penyimpanan</h2>
    <ul>
        <li>Kata sandi disimpan menggunakan algoritma hashing PHP <code>password_hash()</code>, bukan teks biasa.</li>
        <li>Interaksi database menggunakan <em>PDO Prepared Statements</em> untuk mencegah SQL Injection.</li>
        <li>Formulir dilindungi oleh token CSRF dan pembatasan hak akses berbasis sesi (<em>session</em>).</li>
    </ul>

    <h2>5. Penggunaan Identitas &amp; Aset</h2>
    <p>
        Penggunaan nama unit usaha koperasi sekolah dalam proyek pembelajaran ini dilakukan untuk keperluan simulasi
        akademik atas izin dan observasi proses bisnis secara terbatas tanpa mengakses sistem internal sekolah.
        Seluruh ikon/ilustrasi produk menggunakan aset vektor internal bebas hak cipta.
    </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
