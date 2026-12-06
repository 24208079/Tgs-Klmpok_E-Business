<?php
require_once __DIR__ . '/../includes/init.php';
$pageTitle = 'Manajemen Produk & Kategori';
require_once __DIR__ . '/../includes/admin-header.php';

$categories = $pdo->query("
    SELECT c.id, c.nama_kategori, COUNT(p.id) AS jumlah_produk
    FROM categories c
    LEFT JOIN products p ON p.category_id = c.id
    GROUP BY c.id, c.nama_kategori
    ORDER BY c.nama_kategori ASC
")->fetchAll();
$products = $pdo->query("
    SELECT p.*, c.nama_kategori
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
")->fetchAll();
?>

<div class="section-header">
    <div>
        <h1 style="margin:0;">Manajemen Produk</h1>
        <small style="color:var(--muted);">Kelola daftar produk, harga, kategori, dan stok koperasi.</small>
    </div>
    <a href="tambah-produk.php" class="btn btn-primary">+ Tambah Produk Baru</a>
</div>

<div class="card" style="margin-bottom:22px;">
    <h2 style="margin-top:0;font-size:1.1rem;">Manajemen Kategori Produk</h2>
    <form action="../proses/produk-proses.php" method="POST" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:18px;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_category">
        <input type="text" name="nama_kategori" class="form-control" style="max-width:320px;" maxlength="100" required placeholder="Tambah kategori baru (misal: Alat Tulis)">
        <button type="submit" class="btn btn-outline">Simpan Kategori</button>
    </form>

    <?php if (empty($categories)): ?>
        <p style="margin:0;color:var(--muted);">Belum ada kategori produk.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <?php $catId = (int) $cat['id']; ?>
                        <tr>
                            <td>
                                <form action="../proses/produk-proses.php" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update_category">
                                    <input type="hidden" name="id" value="<?= $catId ?>">
                                    <input type="text"
                                           name="nama_kategori"
                                           class="form-control"
                                           style="max-width:260px;padding:7px 10px;"
                                           value="<?= e($cat['nama_kategori']) ?>"
                                           maxlength="100"
                                           required
                                           aria-label="Edit nama kategori <?= e($cat['nama_kategori']) ?>">
                                    <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                </form>
                            </td>
                            <td>
                                <span class="badge badge-neutral"><?= (int) $cat['jumlah_produk'] ?> produk</span>
                            </td>
                            <td>
                                <form action="../proses/produk-proses.php" method="POST" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_category">
                                    <input type="hidden" name="id" value="<?= $catId ?>">
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            data-confirm="Hapus kategori '<?= e($cat['nama_kategori']) ?>'?">
                                        Hapus Kategori
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="5">Belum ada produk.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <?php
                        $stok = (int) $p['stok'];
                        $badge = $stok <= 0 ? 'badge-danger' : ($stok <= 10 ? 'badge-warning' : 'badge-success');
                        ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <img src="<?= e(product_image_url($p['gambar'] ?? '', $p['nama_produk'])) ?>"
                                         alt="<?= e($p['nama_produk']) ?>"
                                         style="width:44px;height:44px;object-fit:contain;border-radius:8px;background:#f7fbf8;">
                                    <div>
                                        <strong><?= e($p['nama_produk']) ?></strong><br>
                                        <small style="color:var(--muted);"><?= e($p['deskripsi'] ?? '') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= e($p['nama_kategori'] ?? 'Umum') ?></td>
                            <td><strong><?= rupiah($p['harga']) ?></strong></td>
                            <td><span class="badge <?= $badge ?>"><?= $stok ?> unit</span></td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <a href="edit-produk.php?id=<?= (int) $p['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                                    <form action="../proses/produk-proses.php" method="POST" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_product">
                                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" data-confirm="Hapus produk '<?= e($p['nama_produk']) ?>'?">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
