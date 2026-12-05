<?php
require_once __DIR__ . '/includes/init.php';

$stmtCat = $pdo->query("SELECT id, nama_kategori FROM categories ORDER BY nama_kategori ASC");
$categories = $stmtCat->fetchAll();

// Produk unggulan / stok tersedia (prioritaskan yang populer atau terbaru)
$stmtProd = $pdo->query("
    SELECT p.*, c.nama_kategori,
           COALESCE(SUM(CASE WHEN o.status IN ('diproses','selesai') THEN oi.jumlah ELSE 0 END), 0) AS terjual
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN order_items oi ON p.id = oi.product_id
    LEFT JOIN orders o ON oi.order_id = o.id
    GROUP BY p.id, c.nama_kategori
    ORDER BY terjual DESC, p.id ASC
    LIMIT 8
");
$featuredProducts = $stmtProd->fetchAll();

$pageTitle = 'Beranda - Koperasi Sekolah SMKS Kristen 1 Tomohon';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-card">
    <div>
        <h1>Sistem Informasi E-Business Koperasi Sekolah</h1>
        <p>
            Belanja kebutuhan makanan ringan, minuman, roti, dan voucher WiFi sekolah di
            <strong>Koperasi SMKS Kristen 1 Tomohon</strong> secara cepat, transparan, dan terintegrasi.
        </p>
        <div class="hero-actions">
            <a href="produk.php" class="btn btn-white">Jelajahi Katalog Produk</a>
            <a href="keranjang.php" class="btn btn-outline-light">Lihat Keranjang (<?= cart_count() ?>)</a>
        </div>
    </div>

    <div class="hero-info-box">
        <h3>Informasi Layanan Koperasi</h3>
        <ul class="hero-info-list">
            <li><strong>Pengelola:</strong> Pihak Sekolah / Pengurus Koperasi</li>
            <li><strong>Pembeli:</strong> Siswa, Guru, &amp; Perangkat Sekolah</li>
            <li><strong>Jam Operasional:</strong> 08.00 WITA s/d Sekolah Tutup</li>
            <li><strong>Pembayaran:</strong> Tunai di Koperasi &amp; Simulasi QRIS</li>
            <li><strong>Produk Terlaris:</strong> Minuman &amp; Air Mineral</li>
        </ul>
    </div>
</section>

<section style="margin-bottom:28px;">
    <div class="section-header">
        <h2>Kategori Layanan</h2>
        <a href="produk.php">Lihat Semua Produk →</a>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:10px;">
        <a href="produk.php" class="btn btn-outline btn-sm">Semua Kategori</a>
        <?php foreach ($categories as $cat): ?>
            <a href="produk.php?kategori=<?= (int) $cat['id'] ?>" class="btn btn-outline btn-sm">
                <?= e($cat['nama_kategori']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <div class="section-header">
        <h2>Produk Unggulan Koperasi</h2>
        <a href="produk.php" class="btn btn-outline btn-sm">Buka Katalog Lengkap</a>
    </div>

    <?php if (empty($featuredProducts)): ?>
        <div class="card">
            <p style="margin:0;color:var(--muted);">Belum ada produk yang tersedia saat ini.</p>
        </div>
    <?php else: ?>
        <div class="grid-products">
            <?php foreach ($featuredProducts as $item): ?>
                <?php
                $stok = (int) $item['stok'];
                $stokClass = $stok <= 0 ? 'badge-danger' : ($stok <= 10 ? 'badge-warning' : 'badge-success');
                $stokLabel = $stok <= 0 ? 'Habis' : ($stok <= 10 ? "Menipis ({$stok})" : "Stok: {$stok}");
                ?>
                <article class="product-card">
                    <a href="detail-produk.php?id=<?= (int) $item['id'] ?>" class="product-thumb">
                        <img src="<?= e(product_image_url($item['gambar'] ?? '', $item['nama_produk'])) ?>" alt="<?= e($item['nama_produk']) ?>">
                    </a>
                    <div class="product-body">
                        <span class="product-category"><?= e($item['nama_kategori'] ?? 'Umum') ?></span>
                        <h3 class="product-title">
                            <a href="detail-produk.php?id=<?= (int) $item['id'] ?>" style="color:inherit;">
                                <?= e($item['nama_produk']) ?>
                            </a>
                        </h3>
                        <p class="product-desc"><?= e($item['deskripsi'] ?: 'Produk kebutuhan warga sekolah.') ?></p>
                        <div class="product-meta">
                            <span class="product-price"><?= rupiah($item['harga']) ?></span>
                            <span class="badge <?= $stokClass ?>"><?= $stokLabel ?></span>
                        </div>

                        <div class="product-actions">
                            <a href="detail-produk.php?id=<?= (int) $item['id'] ?>" class="btn btn-outline btn-sm" style="flex:1;">Detail</a>
                            <form action="proses/keranjang-proses.php" method="POST" style="flex:1;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
                                <input type="hidden" name="qty" value="1">
                                <input type="hidden" name="redirect" value="../index.php">
                                <button type="submit" class="btn btn-primary btn-sm btn-block" <?= $stok <= 0 ? 'disabled' : '' ?>>
                                    + Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
