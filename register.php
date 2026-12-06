<?php
require_once __DIR__ . '/includes/init.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$nama = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';
    $setuju = isset($_POST['setuju_privasi']);

    if ($nama === '' || mb_strlen($nama) < 3 || mb_strlen($nama) > 80) {
        $errors[] = 'Nama tampilan harus antara 3 hingga 80 karakter.';
    }
    if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
        $errors[] = 'Username harus 4–30 karakter (huruf, angka, atau garis bawah).';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }
    if (!$setuju) {
        $errors[] = 'Anda harus menyetujui kebijakan privasi demonstrasi.';
    }

    if (empty($errors)) {
        $cek = $pdo->prepare("SELECT id FROM users WHERE LOWER(username) = LOWER(?) LIMIT 1");
        $cek->execute([$username]);
        if ($cek->fetch()) {
            $errors[] = 'Username sudah digunakan. Silakan pilih username lain.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'pembeli')");
            $ins->execute([$nama, $username, $hash]);

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $pdo->lastInsertId();
            $_SESSION['nama'] = $nama;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'pembeli';

            set_flash('success', 'Pendaftaran akun simulasi berhasil. Selamat berbelanja!');
            $allowedRedirects = ['index.php', 'produk.php', 'keranjang.php', 'checkout.php', 'riwayat-pesanan.php'];
            $rawRedirect = is_string($_SESSION['after_login_redirect'] ?? null) ? ltrim(trim($_SESSION['after_login_redirect']), './') : '';
            unset($_SESSION['after_login_redirect']);
            $redirect = in_array($rawRedirect, $allowedRedirects, true) ? $rawRedirect : 'index.php';
            if ($redirect === 'checkout.php' && empty($_SESSION['cart'])) {
                $redirect = 'index.php';
            }
            header('Location: ' . BASE_URL . '/' . $redirect);
            exit;
        }
    }
}

$pageTitle = 'Daftar Akun Pembeli - Koperasi ' . APP_SCHOOL_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<div class="card" style="max-width:520px;margin:20px auto;">
    <h1 style="margin-top:0;color:var(--primary);">Daftar Akun Pembeli</h1>
    <p style="color:var(--muted);margin-top:0;font-size:0.93rem;">
        Gunakan nama panggilan atau nama simulasi saja. Jangan memasukkan data pribadi sensitif seperti NIS, alamat rumah, atau nomor HP.
    </p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul style="margin:0;padding-left:18px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="nama">Nama Tampilan (Simulasi)</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= e($nama) ?>" required placeholder="Contoh: Siswa Simulasi 1">
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= e($username) ?>" required placeholder="Minimal 4 karakter, tanpa spasi">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
        </div>

        <div class="form-group">
            <label for="konfirmasi_password">Konfirmasi Password</label>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" required>
        </div>

        <div class="form-group">
            <label style="display:flex;align-items:flex-start;gap:8px;font-weight:400;">
                <input type="checkbox" name="setuju_privasi" value="1" required style="margin-top:4px;">
                <span>Saya memahami sistem ini adalah simulasi pembelajaran dan menyetujui <a href="kebijakan-privasi.php" target="_blank">Kebijakan Privasi</a> serta <a href="syarat-ketentuan.php" target="_blank">Ketentuan Penggunaan</a>.</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Buat Akun Simulasi</button>
    </form>

    <p style="margin-top:16px;text-align:center;font-size:0.92rem;">
        Sudah punya akun? <a href="login.php"><strong>Masuk di sini</strong></a>
    </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
