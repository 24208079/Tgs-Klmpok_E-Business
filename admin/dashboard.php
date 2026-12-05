<?php
require_once __DIR__ . '/../includes/init.php';
$pageTitle = 'Dashboard Admin Koperasi';
require_once __DIR__ . '/../includes/admin-header.php';

// Ringkasan hari ini
$stmtToday = $pdo->query("
    SELECT COUNT(DISTINCT o.id) AS jumlah_transaksi,
           COALESCE(SUM(o.total_harga), 0) AS total_pendapatan
    FROM orders o
    JOIN payments p ON o.id = p.order_id
    WHERE DATE(COALESCE(p.tanggal_bayar, o.tanggal_pesanan)) = CURDATE()
      AND p.status = 'berhasil'
      AND o.status != 'dibatalkan'
");
$todayStats = $stmtToday->fetch();

$totalProduk = (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$menungguCount = (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'menunggu'")->fetchColumn();
$stokMenipisCount = (int) $pdo->query("SELECT COUNT(*) FROM products WHERE stok <= 10")->fetchColumn();

// Daftar produk stok menipis
$lowStockProducts = $pdo->query("
    SELECT p.*, c.nama_kategori
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.stok <= 10
    ORDER BY p.stok ASC, p.nama_produk ASC
    LIMIT 8
")->fetchAll();

// Transaksi terbaru
$recentOrders = $pdo->query("
    SELECT o.*, u.nama AS nama_pembeli, p.metode, p.status AS payment_status
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN payments p ON o.id = p.order_id
    ORDER BY o.id DESC
    LIMIT 6
")->fetchAll();

// Produk terlaris keseluruhan / hari ini
$topProducts = $pdo->query("
    SELECT pr.nama_produk, SUM(oi.jumlah) AS total_terjual, SUM(oi.subtotal) AS total_nilai
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN payments p ON o.id = p.order_id
    JOIN products pr ON oi.product_id = pr.id
    WHERE p.status = 'berhasil' AND o.status != 'dibatalkan'
    GROUP BY pr.id, pr.nama_produk
    ORDER BY total_terjual DESC
    LIMIT 5
")->fetchAll();
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Pendapatan Hari Ini</div>
        <div class="stat-value"><?= rupiah($todayStats['total_pendapatan'] ?? 0) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Transaksi Berhasil Hari Ini</div>
        <div class="stat-value"><?= (int) ($todayStats['jumlah_transaksi'] ?? 0) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Produk</div>
        <div class="stat-value"><?= $totalProduk ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Stok Menipis (&le; 10)</div>
        <div class="stat-value" style="color:<?= $stokMenipisCount > 0 ? 'var(--warning)' : 'var(--primary)' ?>;">
            <?= $stokMenipisCount ?>
        </div>
    </div>
</div>

<?php if ($menungguCount > 0): ?>
    <div class="alert alert-info">
        Terdapat <strong><?= $menungguCount ?></strong> pesanan berstatus <strong>Menunggu</strong>.
        <a href="transaksi.php?status=menunggu"><strong>Periksa transaksi &rarr;</strong></a>
    </div>
<?php endif; ?>

<div class="grid-2" style="margin-bottom:24px;">
    <div class="card">
        <div class="section-header">
            <h2 style="font-size:1.15rem;">Peringatan Stok Menipis</h2>
            <a href="stok.php" class="btn btn-outline btn-sm">Kelola Stok</a>
        </div>

        <?php if (empty($lowStockProducts)): ?>
            <p style="color:var(--muted);margin:0;">Semua stok produk dalam kondisi aman (&gt; 10 unit).</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lowStockProducts as $lp): ?>
                            <tr>
                                <td><strong><?= e($lp['nama_produk']) ?></strong></td>
                                <td><?= e($lp['nama_kategori'] ?? 'Umum') ?></td>
                                <td>
                                    <span class="badge <?= (int) $lp['stok'] <= 0 ? 'badge-danger' : 'badge-warning' ?>">
                                        <?= (int) $lp['stok'] ?> unit
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="section-header">
            <h2 style="font-size:1.15rem;">Produk Paling Laris</h2>
            <a href="laporan.php" class="btn btn-outline btn-sm">Lihat Laporan</a>
        </div>

        <?php if (empty($topProducts)): ?>
            <p style="color:var(--muted);margin:0;">Belum ada transaksi penjualan berhasil.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Terjual</th>
                            <th>Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topProducts as $tp): ?>
                            <tr>
                                <td><strong><?= e($tp['nama_produk']) ?></strong></td>
                                <td><?= (int) $tp['total_terjual'] ?> unit</td>
                                <td><?= rupiah($tp['total_nilai']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="section-header">
        <h2 style="font-size:1.15rem;">Transaksi Terbaru</h2>
        <a href="transaksi.php" class="btn btn-outline btn-sm">Semua Transaksi</a>
    </div>

    <?php if (empty($recentOrders)): ?>
        <p style="color:var(--muted);margin:0;">Belum ada transaksi tercatat.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pembeli</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $ro): ?>
                        <?php
                        $ob = status_order_badge($ro['status']);
                        $pb = status_payment_badge($ro['payment_status'] ?? 'menunggu');
                        ?>
                        <tr>
                            <td><strong><?= e(format_kode_order((int) $ro['id'])) ?></strong></td>
                            <td><?= e($ro['nama_pembeli']) ?></td>
                            <td><?= e($ro['tanggal_pesanan']) ?></td>
                            <td><?= rupiah($ro['total_harga']) ?></td>
                            <td>
                                <?= strtoupper(e($ro['metode'] ?? 'tunai')) ?>
                                <span class="badge <?= e($pb['class']) ?>"><?= e($pb['label']) ?></span>
                            </td>
                            <td><span class="badge <?= e($ob['class']) ?>"><?= e($ob['label']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
