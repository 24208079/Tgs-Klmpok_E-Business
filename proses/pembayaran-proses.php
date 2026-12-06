<?php
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

require_login('login.php');
verify_csrf();

$orderId = (int) ($_POST['order_id'] ?? 0);
$action = $_POST['action'] ?? '';

$stmt = $pdo->prepare("SELECT o.*, p.metode, p.status AS payment_status FROM orders o LEFT JOIN payments p ON o.id = p.order_id WHERE o.id = ? LIMIT 1");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    header('Location: ../riwayat-pesanan.php');
    exit;
}

$isOwner = (int) $order['user_id'] === (int) $_SESSION['user_id'];
if (!$isOwner && !is_admin()) {
    set_flash('error', 'Anda tidak memiliki akses ke pesanan ini.');
    header('Location: ../index.php');
    exit;
}

if (($order['payment_status'] ?? 'menunggu') !== 'menunggu' || $order['status'] === 'dibatalkan') {
    set_flash('warning', 'Status pembayaran pesanan ini sudah diproses dan tidak dapat diubah ulang dari halaman simulasi.');
    header('Location: ../pembayaran.php?order_id=' . $orderId);
    exit;
}

if ($action === 'bayar_berhasil') {
    if (!is_admin()) {
        $targetOrderStatus = 'diproses';
    } else {
        $targetOrderStatus = $order['metode'] === 'tunai' ? 'selesai' : 'diproses';
    }
    $res = sync_order_and_payment($pdo, $orderId, $targetOrderStatus, 'berhasil', true);
    set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Pembayaran simulasi berhasil! Stok barang telah diperbarui otomatis.' : $res['message']);
} elseif ($action === 'bayar_gagal') {
    $res = sync_order_and_payment($pdo, $orderId, 'dibatalkan', 'gagal', true);
    set_flash($res['ok'] ? 'warning' : 'error', $res['ok'] ? 'Simulasi pembayaran ditandai gagal dan pesanan dibatalkan.' : $res['message']);
} else {
    set_flash('error', 'Aksi pembayaran tidak dikenal.');
}

header('Location: ../pembayaran.php?order_id=' . $orderId);
exit;
