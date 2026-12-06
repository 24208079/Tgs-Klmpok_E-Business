<?php
if (!defined('BASE_URL')) {
    http_response_code(403);
    exit('Akses langsung ditolak.');
}
$pageTitle = $pageTitle ?? ('Koperasi Sekolah ' . APP_SCHOOL_NAME);
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$flash = get_flash();
$cartCount = cart_count();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<div class="sim-banner no-print">
    Proyek Simulasi E-Business System • Gunakan data demonstrasi, bukan transaksi uang sungguhan.
</div>
<header class="navbar no-print">
    <div class="container navbar-inner">
        <a href="<?= BASE_URL ?>/index.php" class="brand">
            <img src="<?= BASE_URL ?>/images/logo.svg" alt="Logo Koperasi">
            <span>
                Koperasi Sekolah
                <span class="brand-sub"><?= e(APP_SCHOOL_NAME) ?></span>
            </span>
        </a>

        <button type="button" class="nav-toggle" data-nav-toggle aria-label="Buka navigasi">Menu ☰</button>

        <nav class="nav-links" data-nav-links>
            <a href="<?= BASE_URL ?>/index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Beranda</a>
            <a href="<?= BASE_URL ?>/produk.php" class="<?= in_array($currentPage, ['produk.php', 'detail-produk.php'], true) ? 'active' : '' ?>">Katalog Produk</a>
            <a href="<?= BASE_URL ?>/keranjang.php" class="cart-pill <?= in_array($currentPage, ['keranjang.php', 'checkout.php'], true) ? 'active' : '' ?>">
                Keranjang <span class="cart-badge"><?= $cartCount ?></span>
            </a>

            <?php if (is_logged_in()): ?>
                <a href="<?= BASE_URL ?>/riwayat-pesanan.php" class="<?= in_array($currentPage, ['riwayat-pesanan.php', 'pembayaran.php', 'struk.php'], true) ? 'active' : '' ?>">Pesanan Saya</a>
                <?php if (is_admin()): ?>
                    <a href="<?= BASE_URL ?>/admin/dashboard.php">Panel Admin</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/logout.php" data-confirm="Keluar dari akun saat ini?">Keluar (<?= e($_SESSION['nama'] ?? $_SESSION['username'] ?? 'Pengguna') ?>)</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login.php" class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">Masuk</a>
                <a href="<?= BASE_URL ?>/register.php" class="<?= $currentPage === 'register.php' ? 'active' : '' ?>">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="page-main">
    <div class="container">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
