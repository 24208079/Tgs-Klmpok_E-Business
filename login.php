<?php
require_once __DIR__ . '/includes/init.php';

if (is_logged_in()) {
    header('Location: ' . (is_admin() ? 'admin/dashboard.php' : 'index.php'));
    exit;
}

$pageTitle = 'Masuk - Koperasi Sekolah SMKS Kristen 1 Tomohon';
require_once __DIR__ . '/includes/header.php';
?>

<div class="grid-2" style="max-width:860px;margin:20px auto;align-items:start;">
    <div class="card">
        <h1 style="margin-top:0;color:var(--primary);">Masuk Akun Koperasi</h1>
        <p style="color:var(--muted);margin-top:0;">
            Masuk sebagai pembeli (siswa/guru/warga sekolah) atau pengelola koperasi.
        </p>

        <form action="proses/login-proses.php" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="login">

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required autofocus placeholder="Masukkan username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <p style="margin-top:16px;font-size:0.92rem;text-align:center;">
            Belum punya akun pembeli? <a href="register.php"><strong>Daftar akun simulasi</strong></a>
        </p>
    </div>

    <div class="card" style="background:#f7fcf9;">
        <h2 style="margin-top:0;color:var(--primary);font-size:1.2rem;">Mode Demonstrasi Pembeli</h2>
        <p style="color:var(--muted);font-size:0.93rem;">
            Untuk menguji alur belanja, keranjang, checkout, dan simulasi pembayaran QRIS/Tunai tanpa mengisi data pribadi,
            Anda dapat langsung masuk sebagai akun demo pembeli.
        </p>

        <form action="proses/login-proses.php" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="demo_pembeli">
            <button type="submit" class="btn btn-outline btn-block">Masuk Instan sebagai Pembeli Demo</button>
        </form>

        <hr style="border:none;border-top:1px solid var(--border);margin:18px 0;">
        <small style="color:var(--muted);display:block;">
            <strong>Catatan Privasi:</strong> Sistem ini dibuat untuk proyek pembelajaran E-Business System.
            Jangan gunakan kata sandi asli atau data pribadi sensitif.
        </small>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
