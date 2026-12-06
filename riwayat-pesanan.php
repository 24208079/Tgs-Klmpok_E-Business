<?php
require_once __DIR__ . '/includes/init.php';
require_login('login.php');

$stmt = $pdo->prepare("
    SELECT o.*, p.metode, p.status AS payment_status, p.tanggal_bayar
    FROM orders o
    LEFT JOIN payments p ON o.id = p.order_id
    WHERE o.user_id = ?
    ORDER BY o.id DESC
");
$stmt->execute([(int) $_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$pageTitle = 'Pesanan Saya - Koperasi ' . APP_SCHOOL_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<div class="section-header">
    <h1>Riwayat Pesanan Saya</h1>
    <a href="produk.php" class="btn btn-primary btn-sm">+ Belanja Lagi</a>
</div>

<?php if (empty($orders)): ?>
    <div class="card">
        <p style="margin:0;color:var(--muted);">Anda belum memiliki riwayat pesanan. Silakan pilih produk di <a href="produk.php">Katalog Produk</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status Pembayaran</th>
                    <th>Status Pesanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $ord): ?>
                    <?php
                    $ob = status_order_badge($ord['status']);
                    $pb = status_payment_badge($ord['payment_status'] ?? 'menunggu');
                    ?>
                    <tr>
                        <td><strong><?= e(format_kode_order((int) $ord['id'])) ?></strong></td>
                        <td><?= e($ord['tanggal_pesanan']) ?></td>
                        <td><strong><?= rupiah($ord['total_harga']) ?></strong></td>
                        <td><?= strtoupper(e($ord['metode'] ?? '-')) ?></td>
                        <td><span class="badge <?= e($pb['class']) ?>"><?= e($pb['label']) ?></span></td>
                        <td><span class="badge <?= e($ob['class']) ?>"><?= e($ob['label']) ?></span></td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <a href="pembayaran.php?order_id=<?= (int) $ord['id'] ?>" class="btn btn-outline btn-sm">Detail / Bayar</a>
                                <?php if (($ord['payment_status'] ?? '') === 'berhasil'): ?>
                                    <a href="struk.php?order_id=<?= (int) $ord['id'] ?>" class="btn btn-primary btn-sm">Struk</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
