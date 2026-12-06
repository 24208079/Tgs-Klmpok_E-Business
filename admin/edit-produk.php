<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$produk = $stmt->fetch();

if (!$produk) {
    set_flash('error', 'Produk tidak ditemukan.');
    header('Location: produk.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY nama_kategori ASC")->fetchAll();

$pageTitle = 'Edit Produk';
require_once __DIR__ . '/../includes/admin-header.php';
?>

<p style="margin-top:0;"><a href="produk.php">&larr; Kembali ke Manajemen Produk</a></p>

<div class="card" style="max-width:680px;">
    <h1 style="margin-top:0;font-size:1.35rem;">Edit Produk: <?= e($produk['nama_produk']) ?></h1>

    <form action="../proses/produk-proses.php" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update_product">
        <input type="hidden" name="id" value="<?= (int) $produk['id'] ?>">

        <div class="form-group">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" class="form-control" maxlength="150" value="<?= e($produk['nama_produk']) ?>" required>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (int) $produk['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" class="form-control" min="100" step="100" value="<?= (int) $produk['harga'] ?>" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="stok">Stok Saat Ini</label>
                <input type="number" id="stok" name="stok" class="form-control" min="0" value="<?= (int) $produk['stok'] ?>" required>
            </div>

            <div class="form-group">
                <label for="gambar_preset">Ganti Ikon Bawaan (Opsional)</label>
                <select id="gambar_preset" name="gambar_preset" class="form-control">
                    <option value="">-- Pertahankan Gambar Saat Ini --</option>
                    <option value="aqua.svg">Air Mineral / Minuman</option>
                    <option value="oreo.svg">Biskuit / Snack</option>
                    <option value="superstar.svg">Wafer / Cokelat</option>
                    <option value="roti.svg">Roti &amp; Kue</option>
                    <option value="voucher-wifi.svg">Voucher WiFi</option>
                    <option value="default-produk.svg">Ikon Default Koperasi</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="gambar_file">Atau Unggah Foto Baru (JPG/PNG/WebP maks 2MB)</label>
            <input type="file" id="gambar_file" name="gambar_file" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Singkat</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"><?= e($produk['deskripsi'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
