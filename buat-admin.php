<?php
require_once __DIR__ . '/includes/init.php';

// Cek apakah akun admin sudah tersedia di database
$cekAdmin = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
if ((int) $cekAdmin > 0) {
    http_response_code(403);
    $pageTitle = 'Setup Admin Terkunci';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <div class="card" style="max-width:540px;margin:20px auto;">
        <h1 style="margin-top:0;color:var(--primary);">Setup Admin Sudah Selesai</h1>
        <p>
            Akun administrator koperasi sudah tersedia di database. Demi keamanan, halaman pembuatan admin awal ini
            otomatis dinonaktifkan dan tidak menyimpan kredensial bawaan di source code.
        </p>
        <a href="login.php" class="btn btn-primary">Ke Halaman Login</a>
    </div>
    <?php
    require_once __DIR__ . '/includes/footer.php';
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

    if ($nama === '' || mb_strlen($nama) < 3) {
        $errors[] = 'Nama pengelola minimal 3 karakter.';
    }
    if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
        $errors[] = 'Username harus 4–30 karakter (huruf, angka, atau garis bawah).';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password admin minimal 8 karakter.';
    }
    if ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (empty($errors)) {
        $cekUser = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $cekUser->execute([$username]);
        if ($cekUser->fetch()) {
            $errors[] = 'Username sudah digunakan.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'admin')");
            $ins->execute([$nama, $username, $hash]);

            set_flash('success', 'Akun administrator awal berhasil dibuat. Silakan login.');
            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Setup Administrator Awal - Koperasi SMKS Kristen 1 Tomohon';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card" style="max-width:520px;margin:20px auto;">
    <h1 style="margin-top:0;color:var(--primary);">Setup Administrator Awal</h1>
    <p style="color:var(--muted);font-size:0.92rem;">
        Halaman ini hanya aktif satu kali saat belum ada akun admin di database.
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
            <label for="nama">Nama Pengelola</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= e($nama) ?>" required placeholder="Administrator Koperasi">
        </div>

        <div class="form-group">
            <label for="username">Username Admin</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= e($username) ?>" required placeholder="admin_koperasi">
        </div>

        <div class="form-group">
            <label for="password">Password (minimal 8 karakter)</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="konfirmasi_password">Konfirmasi Password</label>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Buat Akun Admin</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
