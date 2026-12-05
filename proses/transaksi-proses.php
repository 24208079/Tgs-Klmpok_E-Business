<?php
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../checkout.php');
    exit;
}

require_login('login.php');
verify_csrf();

$metode = $_POST['metode'] ?? '';
if (!in_array($metode, ['tunai', 'qris'], true)) {
    set_flash('error', 'Metode pembayaran tidak valid.');
    header('Location: ../checkout.php');
    exit;
}

$cart = cart_items();
if (empty($cart)) {
    set_flash('warning', 'Keranjang belanja kosong.');
    header('Location: ../produk.php');
    exit;
}

try {
    $pdo->beginTransaction();

    $stmtLock = $pdo->prepare("SELECT id, nama_produk, harga, stok FROM products WHERE id = ? FOR UPDATE");
    $orderItems = [];
    $totalHarga = 0.0;

    foreach ($cart as $pid => $qty) {
        $pid = (int) $pid;
        $qty = (int) $qty;
        if ($qty <= 0) {
            continue;
        }
        $stmtLock->execute([$pid]);
        $product = $stmtLock->fetch();

        if (!$product) {
            throw new RuntimeException('Salah satu produk di keranjang tidak lagi tersedia.');
        }
        if ((int) $product['stok'] < $qty) {
            throw new RuntimeException('Stok produk "' . $product['nama_produk'] . '" tidak mencukupi (tersedia: ' . (int) $product['stok'] . ').');
        }

        $harga = (float) $product['harga'];
        $subtotal = $harga * $qty;
        $totalHarga += $subtotal;
        $orderItems[] = [
            'product_id' => $pid,
            'jumlah' => $qty,
            'harga' => $harga,
            'subtotal' => $subtotal,
        ];
    }

    if (empty($orderItems)) {
        throw new RuntimeException('Tidak ada item valid untuk diproses.');
    }

    $stmtOrder = $pdo->prepare("INSERT INTO orders (user_id, total_harga, status) VALUES (?, ?, 'menunggu')");
    $stmtOrder->execute([(int) $_SESSION['user_id'], $totalHarga]);
    $orderId = (int) $pdo->lastInsertId();

    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, jumlah, harga, subtotal) VALUES (?, ?, ?, ?, ?)");
    foreach ($orderItems as $item) {
        $stmtItem->execute([$orderId, $item['product_id'], $item['jumlah'], $item['harga'], $item['subtotal']]);
    }

    $stmtPay = $pdo->prepare("INSERT INTO payments (order_id, metode, status, jumlah_bayar) VALUES (?, ?, 'menunggu', ?)");
    $stmtPay->execute([$orderId, $metode, $totalHarga]);

    $pdo->commit();
    $_SESSION['cart'] = [];

    set_flash('success', 'Pesanan ' . format_kode_order($orderId) . ' berhasil dibuat. Silakan selesaikan pembayaran simulasi.');
    header('Location: ../pembayaran.php?order_id=' . $orderId);
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    set_flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Gagal memproses pesanan.');
    header('Location: ../keranjang.php');
    exit;
}
