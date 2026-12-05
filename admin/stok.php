<?php
require_once __DIR__ . '/../includes/init.php';
$pageTitle = 'Manajemen & Pengecekan Stok';
require_once __DIR__ . '/../includes/admin-header.php';

$products = $pdo->query("
    SELECT p.*, c.nama_kategori
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.stok ASC, p.nama_produk ASC
")->fetchAll();

$logs = $pdo->query("
    SELECT sl.*, p.nama_produk
    FROM stock_logs sl
    JOIN products p ON sl.product_id = p.id
    ORDER BY sl.id DESC
    LIMIT 20
")->fetchAll();
?>

<div class="section-header">
    <div>
        <h1 style="margin:0;">Manajemen &amp; Pengecekan Stok</h1>
        <small style="color:var(--muted);">Mendukung pengecekan stok rutin 2–3 kali sehari dan pencatatan riwayat perubahan stok.</small>
    </div>
</div>

<div class="card" style="margin-bottom:24px;">
    <h2 style="margin-top:0;font-size:1.15rem;">Daftar Stok Produk Saat Ini</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Tambah / Kurangi Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <?php
                    $stok = (int) $p['stok'];
                    $statusClass = $stok <= 0 ? 'badge-danger' : ($stok <= 10 ? 'badge-warning' : 'badge-success');
                    $statusLabel = $stok <= 0 ? 'Habis' : ($stok <= 10 ? 'Stok Menipis' : 'Aman');
                    ?>
                    <tr>
                        <td><strong><?= e($p['nama_produk']) ?></strong></td>
                        <td><?= e($p['nama_kategori'] ?? 'Umum') ?></td>
                        <td><strong><?= $stok ?></strong> unit</td>
                        <td><span class="badge <?= $statusClass ?>"><?= $statusLabel ?></span></td>
                        <td>
                            <form action="../proses/produk-proses.php" method="POST" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="adjust_stock">
                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                <input type="number" name="perubahan" class="form-control" style="width:90px;padding:6px 8px;" required placeholder="+10 / -2">
                                <input type="text" name="keterangan" class="form-control" style="width:180px;padding:6px 8px;" placeholder="Keterangan (opsional)">
                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2 style="margin-top:0;font-size:1.15rem;">Riwayat Perubahan Stok Terbaru</h2>
    <?php if (empty($logs)): ?>
        <p style="margin:0;color:var(--muted);">Belum ada catatan perubahan stok.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Produk</th>
                        <th>Perubahan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $lg): ?>
                        <?php $delta = (int) $lg['perubahan']; ?>
                        <tr>
                            <td><?= e($lg['tanggal']) ?></td>
                            <td><strong><?= e($lg['nama_produk']) ?></strong></td>
                            <td>
                                <span class="badge <?= $delta >= 0 ? 'badge-success' : 'badge-warning' ?>">
                                    <?= $delta >= 0 ? '+' . $delta : $delta ?>
                                </span>
                            </td>
                            <td><?= e($lg['keterangan'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
