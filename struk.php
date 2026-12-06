<?php
require_once __DIR__ . '/includes/init.php';
require_login('login.php');

$orderId = (int) ($_GET['order_id'] ?? 0);
if ($orderId <= 0) {
    set_flash('error', 'Struk pesanan tidak ditemukan.');
    header('Location: riwayat-pesanan.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT o.*, u.nama AS nama_pembeli, p.metode, p.status AS payment_status, p.tanggal_bayar
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN payments p ON o.id = p.order_id
    WHERE o.id = ?
    LIMIT 1
");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('error', 'Struk pesanan tidak ditemukan.');
    header('Location: riwayat-pesanan.php');
    exit;
}

if ((int) $order['user_id'] !== (int) $_SESSION['user_id'] && !is_admin()) {
    set_flash('error', 'Akses ditolak. Anda tidak memiliki izin melihat struk pesanan milik akun lain.');
    header('Location: riwayat-pesanan.php');
    exit;
}

$stmtItems = $pdo->prepare("
    SELECT oi.*, pr.nama_produk
    FROM order_items oi
    JOIN products pr ON oi.product_id = pr.id
    WHERE oi.order_id = ?
");
$stmtItems->execute([$orderId]);
$items = $stmtItems->fetchAll();

$pageTitle = 'Struk ' . format_kode_order($orderId);
require_once __DIR__ . '/includes/header.php';
?>

<div class="card" style="max-width:560px;margin:0 auto;">
    <div style="text-align:center;border-bottom:2px dashed var(--border);padding-bottom:14px;margin-bottom:16px;">
        <h2 style="margin:0;color:var(--primary);">Koperasi Sekolah <?= e(APP_SCHOOL_NAME) ?></h2>
        <small style="color:var(--muted);">Struk Transaksi Simulasi E-Business</small>
    </div>

    <div style="font-size:0.92rem;display:grid;gap:4px;margin-bottom:16px;">
        <div><strong>Kode Transaksi:</strong> <?= e(format_kode_order($orderId)) ?></div>
        <div><strong>Tanggal Pesan:</strong> <?= e($order['tanggal_pesanan']) ?></div>
        <div><strong>Pemesan:</strong> <?= e($order['nama_pembeli']) ?></div>
        <div><strong>Metode Bayar:</strong> <?= strtoupper(e($order['metode'] ?? 'tunai')) ?> (<?= e($order['payment_status'] ?? 'menunggu') ?>)</div>
    </div>

    <div class="table-wrap" style="margin-bottom:16px;">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?= e($it['nama_produk']) ?><br><small><?= rupiah($it['harga']) ?></small></td>
                        <td><?= (int) $it['jumlah'] ?></td>
                        <td><?= rupiah($it['subtotal']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div style="display:flex;justify-content:space-between;font-size:1.18rem;border-top:2px dashed var(--border);padding-top:12px;">
        <strong>TOTAL</strong>
        <strong style="color:var(--primary);"><?= rupiah($order['total_harga']) ?></strong>
    </div>

    <?php if (($order['payment_status'] ?? '') === 'berhasil' && $order['status'] !== 'dibatalkan'): ?>
        <p style="text-align:center;font-size:0.82rem;color:var(--muted);margin-top:16px;">
            Terima kasih telah berbelanja di Koperasi Sekolah.<br>
            <em>Catatan: Struk ini adalah bagian dari simulasi proyek pembelajaran.</em>
        </p>
    <?php else: ?>
        <div class="alert alert-warning" style="margin-top:16px;margin-bottom:0;text-align:center;">
            Transaksi ini berstatus <strong><?= e($order['status']) ?></strong> (pembayaran: <strong><?= e($order['payment_status'] ?? 'menunggu') ?></strong>) dan belum sah sebagai bukti bayar.
        </div>
    <?php endif; ?>

    <div class="no-print" style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:18px;">
        <?php if (($order['payment_status'] ?? '') === 'berhasil' && $order['status'] !== 'dibatalkan'): ?>
            <button type="button" class="btn btn-primary" data-print>Cetak Struk</button>
        <?php endif; ?>
        <a href="pembayaran.php?order_id=<?= $orderId ?>" class="btn btn-outline">Detail Pesanan</a>
        <?php if (is_admin()): ?>
            <a href="admin/transaksi.php" class="btn btn-outline">Kembali ke Panel Admin</a>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
