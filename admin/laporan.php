<?php
require_once __DIR__ . '/../includes/init.php';
$pageTitle = 'Laporan Penjualan Koperasi';
require_once __DIR__ . '/../includes/admin-header.php';

$dari = $_GET['dari'] ?? date('Y-m-d');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) {
    $dari = date('Y-m-d');
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) {
    $sampai = date('Y-m-d');
}
if ($dari > $sampai) {
    [$dari, $sampai] = [$sampai, $dari];
}

// Ringkasan penjualan berhasil pada periode
$stmtSum = $pdo->prepare("
    SELECT COUNT(DISTINCT o.id) AS total_transaksi,
           COALESCE(SUM(o.total_harga), 0) AS total_pendapatan,
           COALESCE(SUM(CASE WHEN p.metode = 'tunai' THEN o.total_harga ELSE 0 END), 0) AS total_tunai,
           COALESCE(SUM(CASE WHEN p.metode = 'qris' THEN o.total_harga ELSE 0 END), 0) AS total_qris
    FROM orders o
    JOIN payments p ON o.id = p.order_id
    WHERE DATE(COALESCE(p.tanggal_bayar, o.tanggal_pesanan)) BETWEEN ? AND ?
      AND p.status = 'berhasil'
      AND o.status != 'dibatalkan'
");
$stmtSum->execute([$dari, $sampai]);
$summary = $stmtSum->fetch();

// Produk terlaris pada periode
$stmtBest = $pdo->prepare("
    SELECT pr.nama_produk, c.nama_kategori,
           SUM(oi.jumlah) AS jumlah_terjual,
           SUM(oi.subtotal) AS total_nilai
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN payments p ON o.id = p.order_id
    JOIN products pr ON oi.product_id = pr.id
    LEFT JOIN categories c ON pr.category_id = c.id
    WHERE DATE(COALESCE(p.tanggal_bayar, o.tanggal_pesanan)) BETWEEN ? AND ?
      AND p.status = 'berhasil'
      AND o.status != 'dibatalkan'
    GROUP BY pr.id, pr.nama_produk, c.nama_kategori
    ORDER BY jumlah_terjual DESC
");
$stmtBest->execute([$dari, $sampai]);
$bestSellers = $stmtBest->fetchAll();

// Daftar transaksi berhasil pada periode
$stmtList = $pdo->prepare("
    SELECT o.id, COALESCE(p.tanggal_bayar, o.tanggal_pesanan) AS tanggal_pesanan, o.total_harga, o.status, u.nama AS nama_pembeli, p.metode
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN payments p ON o.id = p.order_id
    WHERE DATE(COALESCE(p.tanggal_bayar, o.tanggal_pesanan)) BETWEEN ? AND ?
      AND p.status = 'berhasil'
      AND o.status != 'dibatalkan'
    ORDER BY o.id DESC
");
$stmtList->execute([$dari, $sampai]);
$transactions = $stmtList->fetchAll();
?>

<form method="GET" class="filter-bar no-print">
    <div>
        <label style="font-size:0.84rem;font-weight:600;">Dari Tanggal</label><br>
        <input type="date" name="dari" value="<?= e($dari) ?>" class="form-control">
    </div>
    <div>
        <label style="font-size:0.84rem;font-weight:600;">Sampai Tanggal</label><br>
        <input type="date" name="sampai" value="<?= e($sampai) ?>" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary" style="margin-top:20px;">Tampilkan Laporan</button>
    <button type="button" class="btn btn-outline" style="margin-top:20px;" data-print>Cetak Laporan (Kepala Sekolah)</button>
</form>

<div class="card" style="margin-bottom:24px;">
    <div style="text-align:center;border-bottom:2px solid var(--border);padding-bottom:14px;margin-bottom:20px;">
        <h1 style="margin:0;color:var(--primary);font-size:1.45rem;">LAPORAN PENJUALAN KOPERASI SEKOLAH</h1>
        <p style="margin:4px 0 0;color:var(--muted);">
            <?= e(APP_SCHOOL_NAME) ?> • Periode: <strong><?= e($dari) ?></strong> s/d <strong><?= e($sampai) ?></strong>
        </p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-value"><?= rupiah($summary['total_pendapatan'] ?? 0) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Jumlah Transaksi Berhasil</div>
            <div class="stat-value"><?= (int) ($summary['total_transaksi'] ?? 0) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pembayaran Tunai</div>
            <div class="stat-value"><?= rupiah($summary['total_tunai'] ?? 0) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pembayaran QRIS Simulasi</div>
            <div class="stat-value"><?= rupiah($summary['total_qris'] ?? 0) ?></div>
        </div>
    </div>

    <h2 style="font-size:1.15rem;margin-top:10px;">Rekap Produk Terlaris</h2>
    <?php if (empty($bestSellers)): ?>
        <p style="color:var(--muted);">Belum ada data penjualan berhasil pada periode ini.</p>
    <?php else: ?>
        <div class="table-wrap" style="margin-bottom:24px;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Jumlah Terjual</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bestSellers as $idx => $bs): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><strong><?= e($bs['nama_produk']) ?></strong></td>
                            <td><?= e($bs['nama_kategori'] ?? 'Umum') ?></td>
                            <td><?= (int) $bs['jumlah_terjual'] ?> unit</td>
                            <td><strong><?= rupiah($bs['total_nilai']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h2 style="font-size:1.15rem;">Rincian Transaksi Berhasil</h2>
    <?php if (empty($transactions)): ?>
        <p style="color:var(--muted);">Tidak ada transaksi berhasil pada periode ini.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Metode</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $tr): ?>
                        <tr>
                            <td><strong><?= e(format_kode_order((int) $tr['id'])) ?></strong></td>
                            <td><?= e($tr['tanggal_pesanan']) ?></td>
                            <td><?= e($tr['nama_pembeli']) ?></td>
                            <td><?= strtoupper(e($tr['metode'])) ?></td>
                            <td><strong><?= rupiah($tr['total_harga']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div style="display:flex;justify-content:space-between;margin-top:36px;padding-top:16px;flex-wrap:wrap;gap:24px;">
        <div style="min-width:220px;text-align:center;">
            <p style="margin-bottom:58px;">Mengetahui,<br><strong>Kepala Sekolah <?= e(APP_SCHOOL_NAME) ?></strong></p>
            <p style="border-top:1px solid #333;padding-top:6px;margin:0;">( _________________________ )</p>
        </div>
        <div style="min-width:220px;text-align:center;">
            <p style="margin-bottom:58px;">Tomohon, <?= date('d/m/Y') ?><br><strong>Pengelola Koperasi Sekolah</strong></p>
            <p style="border-top:1px solid #333;padding-top:6px;margin:0;"><?= e($_SESSION['nama'] ?? 'Administrator Koperasi') ?></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
