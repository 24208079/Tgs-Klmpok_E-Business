<?php
require_once __DIR__ . '/includes/init.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT p.*, c.nama_kategori
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ?
    LIMIT 1
");
$stmt->execute([$id]);
$produk = $stmt->fetch();

if (!$produk) {
    set_flash('error', 'Produk tidak ditemukan.');
    header('Location: produk.php');
    exit;
}

$stok = (int) $produk['stok'];
$stokClass = $stok <= 0 ? 'badge-danger' : ($stok <= 10 ? 'badge-warning' : 'badge-success');
$stokText = $stok <= 0 ? 'Stok Habis' : ($stok <= 10 ? "Stok Menipis: {$stok} unit" : "Tersedia: {$stok} unit");

$stmtRelated = $pdo->prepare("
    SELECT p.*, c.nama_kategori
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id != ?
    ORDER BY (p.category_id = ?) DESC, p.id ASC
    LIMIT 4
");
$stmtRelated->execute([$id, $produk['category_id']]);
$related = $stmtRelated->fetchAll();

$pageTitle = $produk['nama_produk'] . ' - Koperasi SMKS Kristen 1 Tomohon';
require_once __DIR__ . '/includes/header.php';
?>

<p style="margin-top:0;"><a href="produk.php">&larr; Kembali ke Katalog Produk</a></p>

<div class="card grid-2" style="align-items:center;margin-bottom:28px;">
    <div style="background:#f8fbf9;border-radius:14px;padding:24px;border:1px solid var(--border);text-align:center;">
        <img src="<?= e(product_image_url($produk['gambar'] ?? '', $produk['nama_produk'])) ?>"
             alt="<?= e($produk['nama_produk']) ?>"
             style="max-height:280px;margin:0 auto;object-fit:contain;">
    </div>

    <div>
        <span class="badge badge-info" style="margin-bottom:8px;"><?= e($produk['nama_kategori'] ?? 'Umum') ?></span>
        <h1 style="margin:6px 0 10px;"><?= e($produk['nama_produk']) ?></h1>
        <div style="font-size:1.7rem;font-weight:700;color:var(--primary);margin-bottom:12px;">
            <?= rupiah($produk['harga']) ?>
        </div>

        <p style="margin-bottom:16px;">
            <span class="badge <?= $stokClass ?>"><?= $stokText ?></span>
        </p>

        <p style="color:var(--muted);margin-bottom:22px;">
            <?= nl2br(e($produk['deskripsi'] ?: 'Produk koperasi sekolah SMKS Kristen 1 Tomohon dengan harga terjangkau untuk siswa, guru, dan perangkat sekolah.')) ?>
        </p>

        <?php if ($stok > 0): ?>
            <form action="proses/keranjang-proses.php" method="POST" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= (int) $produk['id'] ?>">
                <input type="hidden" name="redirect" value="../keranjang.php">

                <div class="form-group" style="margin-bottom:0;width:120px;">
                    <label for="qty">Jumlah</label>
                    <input type="number" id="qty" name="qty" class="form-control" value="1" min="1" max="<?= $stok ?>" required>
                </div>

                <button type="submit" class="btn btn-primary" style="height:44px;">
                    + Tambah ke Keranjang
                </button>
            </form>
        <?php else: ?>
            <div class="alert alert-warning" style="margin-bottom:0;">
                Stok produk ini sedang kosong. Silakan cek kembali setelah petugas melakukan pengisian stok.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($related)): ?>
    <section>
        <div class="section-header">
            <h2>Produk Lainnya</h2>
        </div>
        <div class="grid-products">
            <?php foreach ($related as $item): ?>
                <article class="product-card">
                    <a href="detail-produk.php?id=<?= (int) $item['id'] ?>" class="product-thumb">
                        <img src="<?= e(product_image_url($item['gambar'] ?? '', $item['nama_produk'])) ?>" alt="<?= e($item['nama_produk']) ?>">
                    </a>
                    <div class="product-body">
                        <span class="product-category"><?= e($item['nama_kategori'] ?? 'Umum') ?></span>
                        <h3 class="product-title"><?= e($item['nama_produk']) ?></h3>
                        <div class="product-meta">
                            <span class="product-price"><?= rupiah($item['harga']) ?></span>
                            <span class="badge badge-neutral">Stok: <?= (int) $item['stok'] ?></span>
                        </div>
                        <a href="detail-produk.php?id=<?= (int) $item['id'] ?>" class="btn btn-outline btn-sm btn-block">Lihat Detail</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
