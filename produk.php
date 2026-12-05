<?php
require_once __DIR__ . '/includes/init.php';

$q = trim($_GET['q'] ?? '');
$kategoriId = (int) ($_GET['kategori'] ?? 0);
$stokFilter = $_GET['stok'] ?? 'semua';

$stmtCat = $pdo->query("SELECT id, nama_kategori FROM categories ORDER BY nama_kategori ASC");
$categories = $stmtCat->fetchAll();

$where = [];
$params = [];

if ($q !== '') {
    $where[] = "(p.nama_produk LIKE ? OR p.deskripsi LIKE ?)";
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
}
if ($kategoriId > 0) {
    $where[] = "p.category_id = ?";
    $params[] = $kategoriId;
}
if ($stokFilter === 'tersedia') {
    $where[] = "p.stok > 0";
} elseif ($stokFilter === 'menipis') {
    $where[] = "p.stok > 0 AND p.stok <= 10";
}

$sql = "SELECT p.*, c.nama_kategori FROM products p LEFT JOIN categories c ON p.category_id = c.id";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY p.nama_produk ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produk = $stmt->fetchAll();

$pageTitle = 'Katalog Produk - Koperasi SMKS Kristen 1 Tomohon';
require_once __DIR__ . '/includes/header.php';
?>

<div class="section-header">
    <div>
        <h1>Katalog Produk Koperasi</h1>
        <small style="color:var(--muted);">Menampilkan <?= count($produk) ?> produk dari database koperasi</small>
    </div>
    <a href="keranjang.php" class="btn btn-primary btn-sm">Lihat Keranjang (<?= cart_count() ?>)</a>
</div>

<form method="GET" class="filter-bar">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari produk (misal: Aqua, Roti, Oreo, WiFi)...">

    <select name="kategori">
        <option value="0">Semua Kategori</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= $kategoriId === (int) $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['nama_kategori']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="stok">
        <option value="semua" <?= $stokFilter === 'semua' ? 'selected' : '' ?>>Semua Status Stok</option>
        <option value="tersedia" <?= $stokFilter === 'tersedia' ? 'selected' : '' ?>>Stok Tersedia</option>
        <option value="menipis" <?= $stokFilter === 'menipis' ? 'selected' : '' ?>>Stok Menipis (&le; 10)</option>
    </select>

    <button type="submit" class="btn btn-primary">Filter</button>
    <?php if ($q !== '' || $kategoriId > 0 || $stokFilter !== 'semua'): ?>
        <a href="produk.php" class="btn btn-outline">Reset</a>
    <?php endif; ?>
</form>

<?php if (empty($produk)): ?>
    <div class="card">
        <p style="margin:0;color:var(--muted);">Produk yang Anda cari tidak ditemukan. Coba ubah kata kunci atau filter kategori.</p>
    </div>
<?php else: ?>
    <div class="grid-products">
        <?php foreach ($produk as $item): ?>
            <?php
            $stok = (int) $item['stok'];
            $stokClass = $stok <= 0 ? 'badge-danger' : ($stok <= 10 ? 'badge-warning' : 'badge-success');
            $stokLabel = $stok <= 0 ? 'Habis' : ($stok <= 10 ? "Menipis ({$stok})" : "Stok: {$stok}");
            $redirectBack = '../produk.php' . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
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
                    <p class="product-desc"><?= e($item['deskripsi'] ?: 'Tersedia di Koperasi SMKS Kristen 1 Tomohon.') ?></p>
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
                            <input type="hidden" name="redirect" value="<?= e($redirectBack) ?>">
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
