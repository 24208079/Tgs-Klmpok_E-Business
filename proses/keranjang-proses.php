<?php
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../keranjang.php');
    exit;
}

verify_csrf();

$action = $_POST['action'] ?? '';
$redirect = $_POST['redirect'] ?? '../keranjang.php';
// Batasi redirect internal agar aman
if (str_contains($redirect, '://') || str_starts_with($redirect, '//')) {
    $redirect = '../keranjang.php';
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action === 'add') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    $qty = max(1, (int) ($_POST['qty'] ?? 1));

    $stmt = $pdo->prepare("SELECT id, nama_produk, stok FROM products WHERE id = ? LIMIT 1");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        set_flash('error', 'Produk tidak ditemukan.');
        header('Location: ../produk.php');
        exit;
    }

    $currentQty = (int) ($_SESSION['cart'][$productId] ?? 0);
    $newQty = $currentQty + $qty;

    if ((int) $product['stok'] <= 0) {
        set_flash('warning', 'Stok produk "' . $product['nama_produk'] . '" sedang habis.');
        header('Location: ' . $redirect);
        exit;
    }

    if ($newQty > (int) $product['stok']) {
        $newQty = (int) $product['stok'];
        set_flash('warning', 'Jumlah untuk "' . $product['nama_produk'] . '" disesuaikan ke batas stok tersedia (' . $newQty . ').');
    } else {
        set_flash('success', '"' . $product['nama_produk'] . '" ditambahkan ke keranjang.');
    }

    $_SESSION['cart'][$productId] = $newQty;
    header('Location: ' . $redirect);
    exit;
}

if ($action === 'update') {
    $quantities = $_POST['qty'] ?? [];
    if (is_array($quantities)) {
        $stmt = $pdo->prepare("SELECT id, nama_produk, stok FROM products WHERE id = ? LIMIT 1");
        foreach ($quantities as $pid => $qtyVal) {
            $pid = (int) $pid;
            $qty = (int) $qtyVal;
            if ($qty <= 0) {
                unset($_SESSION['cart'][$pid]);
                continue;
            }
            $stmt->execute([$pid]);
            $prod = $stmt->fetch();
            if (!$prod || (int) $prod['stok'] <= 0) {
                unset($_SESSION['cart'][$pid]);
                continue;
            }
            $_SESSION['cart'][$pid] = min($qty, (int) $prod['stok']);
        }
        set_flash('success', 'Keranjang belanja berhasil diperbarui.');
    }
    header('Location: ../keranjang.php');
    exit;
}

if ($action === 'remove') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    unset($_SESSION['cart'][$productId]);
    set_flash('info', 'Produk dihapus dari keranjang.');
    header('Location: ../keranjang.php');
    exit;
}

if ($action === 'clear') {
    $_SESSION['cart'] = [];
    set_flash('info', 'Keranjang belanja dikosongkan.');
    header('Location: ../keranjang.php');
    exit;
}

header('Location: ../keranjang.php');
exit;
