<?php
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

verify_csrf();

function resolve_after_login_redirect(): string
{
    $allowedRedirects = ['index.php', 'produk.php', 'keranjang.php', 'checkout.php', 'riwayat-pesanan.php'];
    $raw = $_SESSION['after_login_redirect'] ?? '';
    unset($_SESSION['after_login_redirect']);

    if (!is_string($raw) || $raw === '') {
        return 'index.php';
    }

    $candidate = ltrim(trim($raw), './');
    if (!in_array($candidate, $allowedRedirects, true)) {
        return 'index.php';
    }

    if ($candidate === 'checkout.php' && empty($_SESSION['cart'])) {
        return 'index.php';
    }

    return $candidate;
}

$action = $_POST['action'] ?? 'login';

if ($action === 'demo_pembeli') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = 'pembeli_demo' LIMIT 1");
    $stmt->execute();
    $demoUser = $stmt->fetch();

    if (!$demoUser) {
        $hash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        $ins = $pdo->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'pembeli')");
        $ins->execute(['Pembeli Demo', 'pembeli_demo', $hash]);
        $stmt->execute();
        $demoUser = $stmt->fetch();
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $demoUser['id'];
    $_SESSION['nama'] = $demoUser['nama'];
    $_SESSION['username'] = $demoUser['username'];
    $_SESSION['role'] = $demoUser['role'];

    set_flash('success', 'Berhasil masuk menggunakan Akun Demo Pembeli.');
    $redirect = resolve_after_login_redirect();
    header('Location: ' . BASE_URL . '/' . $redirect);
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    set_flash('error', 'Username dan password wajib diisi.');
    header('Location: ../login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('error', 'Username atau password salah.');
    header('Location: ../login.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

set_flash('success', 'Selamat datang, ' . $user['nama'] . '!');

if (in_array($user['role'], ['admin', 'petugas'], true)) {
    unset($_SESSION['after_login_redirect']);
    header('Location: ../admin/dashboard.php');
    exit;
}

$redirect = resolve_after_login_redirect();
header('Location: ' . BASE_URL . '/' . $redirect);
exit;
