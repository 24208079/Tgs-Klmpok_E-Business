<?php
require_admin();
$pageTitle = $pageTitle ?? 'Admin Koperasi - SMKS Kristen 1 Tomohon';
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$flash = get_flash();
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
<div class="admin-shell">
    <aside class="admin-sidebar no-print">
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="brand">
            <img src="<?= BASE_URL ?>/images/logo.svg" alt="Logo Koperasi">
            <span>
                Admin Koperasi
                <span class="brand-sub">SMKS Kristen 1 Tomohon</span>
            </span>
        </a>

        <nav class="admin-nav">
            <a href="<?= BASE_URL ?>/admin/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="<?= BASE_URL ?>/admin/produk.php" class="<?= in_array($currentPage, ['produk.php', 'tambah-produk.php', 'edit-produk.php'], true) ? 'active' : '' ?>">Manajemen Produk</a>
            <a href="<?= BASE_URL ?>/admin/stok.php" class="<?= $currentPage === 'stok.php' ? 'active' : '' ?>">Manajemen Stok</a>
            <a href="<?= BASE_URL ?>/admin/transaksi.php" class="<?= $currentPage === 'transaksi.php' ? 'active' : '' ?>">Transaksi & Kasir</a>
            <a href="<?= BASE_URL ?>/admin/laporan.php" class="<?= $currentPage === 'laporan.php' ? 'active' : '' ?>">Laporan Penjualan</a>
            <hr style="border:none;border-top:1px solid rgba(255,255,255,0.18);width:100%;">
            <a href="<?= BASE_URL ?>/index.php">Lihat Halaman Pembeli</a>
            <a href="<?= BASE_URL ?>/logout.php" data-confirm="Keluar dari akun admin?">Keluar</a>
        </nav>
    </aside>

    <div class="admin-content">
        <div class="admin-topbar no-print">
            <div>
                <strong style="font-size:1.1rem;"><?= e($pageTitle) ?></strong><br>
                <small style="color:var(--muted);">Pengelola: <?= e($_SESSION['nama'] ?? $_SESSION['username']) ?> (<?= e($_SESSION['role'] ?? 'admin') ?>)</small>
            </div>
            <div>
                <a href="<?= BASE_URL ?>/admin/transaksi.php#kasir" class="btn btn-primary btn-sm">+ Catat Penjualan Langsung</a>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> no-print">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
