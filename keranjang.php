<?php
require_once __DIR__ . '/includes/init.php';

$cart = cart_items();
$items = [];
$grandTotal = 0;
$adjustedNotice = false;

if (!empty($cart)) {
    $ids = array_map('intval', array_keys($cart));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT p.*, c.nama_kategori FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id IN ($placeholders)");
    $stmt->execute($ids);
    $productsById = [];
    foreach ($stmt->fetchAll() as $row) {
        $productsById[(int) $row['id']] = $row;
    }

    foreach ($cart as $pid => $qty) {
        $pid = (int) $pid;
        if (!isset($productsById[$pid])) {
            unset($_SESSION['cart'][$pid]);
            $adjustedNotice = true;
            continue;
        }
        $prod = $productsById[$pid];
        $origQty = (int) $qty;
        $qty = min($origQty, max(0, (int) $prod['stok']));
        if ($qty !== $origQty) {
            $adjustedNotice = true;
        }
        if ($qty <= 0) {
            unset($_SESSION['cart'][$pid]);
            continue;
        }
        $_SESSION['cart'][$pid] = $qty;
        $subtotal = (float) $prod['harga'] * $qty;
        $grandTotal += $subtotal;
        $items[] = [
            'product' => $prod,
            'qty' => $qty,
            'subtotal' => $subtotal,
        ];
    }
}

$pageTitle = 'Keranjang Belanja - Koperasi SMKS Kristen 1 Tomohon';
require_once __DIR__ . '/includes/header.php';
?>

<?php if ($adjustedNotice): ?>
    <div class="alert alert-warning">
        Sebagian item di keranjang disesuaikan otomatis karena ada perubahan stok produk di koperasi.
    </div>
<?php endif; ?>

<div class="section-header">
    <h1>Keranjang Belanja</h1>
    <a href="produk.php" class="btn btn-outline btn-sm">&larr; Lanjut Belanja</a>
</div>

<?php if (empty($items)): ?>
    <div class="card" style="text-align:center;padding:42px 20px;">
        <h2 style="margin-top:0;">Keranjang Anda Masih Kosong</h2>
        <p style="color:var(--muted);margin-bottom:20px;">Silakan pilih produk minuman, makanan, roti, atau voucher WiFi dari katalog koperasi.</p>
        <a href="produk.php" class="btn btn-primary">Lihat Katalog Produk</a>
    </div>
<?php else: ?>
    <div class="grid-checkout">
        <div class="card">
            <form action="proses/keranjang-proses.php" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update">

                <div class="table-wrap" style="border:none;">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th style="width:110px;">Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $row): ?>
                                <?php $p = $row['product']; ?>
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <img src="<?= e(product_image_url($p['gambar'] ?? '', $p['nama_produk'])) ?>"
                                                 alt="<?= e($p['nama_produk']) ?>"
                                                 style="width:48px;height:48px;object-fit:contain;border-radius:8px;background:#f7fbf8;">
                                            <div>
                                                <strong><?= e($p['nama_produk']) ?></strong><br>
                                                <small style="color:var(--muted);">Stok tersedia: <?= (int) $p['stok'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= rupiah($p['harga']) ?></td>
                                    <td>
                                        <input type="number"
                                               name="qty[<?= (int) $p['id'] ?>]"
                                               value="<?= (int) $row['qty'] ?>"
                                               min="1"
                                               max="<?= (int) $p['stok'] ?>"
                                               class="form-control"
                                               style="padding:7px 9px;">
                                    </td>
                                    <td><strong><?= rupiah($row['subtotal']) ?></strong></td>
                                    <td>
                                        <button type="submit"
                                                form="remove-<?= (int) $p['id'] ?>"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:16px;">
                    <button type="submit" class="btn btn-outline">Perbarui Jumlah</button>
                    <button type="submit" form="clear-cart-form" class="btn btn-danger btn-sm" data-confirm="Kosongkan seluruh keranjang?">Kosongkan Keranjang</button>
                </div>
            </form>

            <?php foreach ($items as $row): ?>
                <form id="remove-<?= (int) $row['product']['id'] ?>" action="proses/keranjang-proses.php" method="POST" style="display:none;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="<?= (int) $row['product']['id'] ?>">
                </form>
            <?php endforeach; ?>

            <form id="clear-cart-form" action="proses/keranjang-proses.php" method="POST" style="display:none;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="clear">
            </form>
        </div>

        <aside class="card">
            <h2 style="margin-top:0;">Ringkasan Belanja</h2>
            <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                <span>Total Item</span>
                <strong><?= cart_count() ?> item</strong>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:1.2rem;padding-top:12px;border-top:1px solid var(--border);margin-bottom:18px;">
                <strong>Total Bayar</strong>
                <strong style="color:var(--primary);"><?= rupiah($grandTotal) ?></strong>
            </div>

            <a href="checkout.php" class="btn btn-primary btn-block">Lanjut ke Checkout &rarr;</a>
            <p style="font-size:0.84rem;color:var(--muted);margin-bottom:0;margin-top:12px;">
                Stok barang akan diperiksa ulang secara otomatis pada saat konfirmasi checkout dan pembayaran.
            </p>
        </aside>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
