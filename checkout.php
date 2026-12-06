<?php
require_once __DIR__ . '/includes/init.php';

if (!is_logged_in()) {
    $_SESSION['after_login_redirect'] = 'checkout.php';
    set_flash('warning', 'Silakan masuk atau gunakan Akun Demo Pembeli untuk melanjutkan checkout.');
    header('Location: login.php');
    exit;
}

$cart = cart_items();
if (empty($cart)) {
    set_flash('warning', 'Keranjang belanja masih kosong.');
    header('Location: produk.php');
    exit;
}

$ids = array_map('intval', array_keys($cart));
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$productsById = [];
foreach ($stmt->fetchAll() as $row) {
    $productsById[(int) $row['id']] = $row;
}

$items = [];
$grandTotal = 0;
foreach ($cart as $pid => $qty) {
    $pid = (int) $pid;
    $qty = (int) $qty;
    if (!isset($productsById[$pid]) || $qty <= 0) {
        continue;
    }
    $prod = $productsById[$pid];
    if ((int) $prod['stok'] < $qty) {
        set_flash('warning', 'Stok "' . $prod['nama_produk'] . '" berubah (tersedia: ' . (int) $prod['stok'] . '). Silakan periksa keranjang Anda.');
        header('Location: keranjang.php');
        exit;
    }
    $subtotal = (float) $prod['harga'] * $qty;
    $grandTotal += $subtotal;
    $items[] = [
        'product' => $prod,
        'qty' => $qty,
        'subtotal' => $subtotal,
    ];
}

if (empty($items)) {
    set_flash('warning', 'Tidak ada produk valid di keranjang.');
    header('Location: keranjang.php');
    exit;
}

$pageTitle = 'Checkout Pesanan - Koperasi ' . APP_SCHOOL_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<div class="section-header">
    <h1>Checkout &amp; Konfirmasi Pesanan</h1>
    <a href="keranjang.php" class="btn btn-outline btn-sm">&larr; Kembali ke Keranjang</a>
</div>

<div class="grid-checkout">
    <form action="proses/transaksi-proses.php" method="POST" class="card">
        <?= csrf_field() ?>

        <h2 style="margin-top:0;">Informasi Pemesan (Simulasi)</h2>
        <div class="form-group">
            <label>Nama Akun</label>
            <input type="text" class="form-control" value="<?= e($_SESSION['nama'] ?? $_SESSION['username'] ?? 'Pengguna') ?>" readonly>
            <small style="color:var(--muted);">Sistem tidak mengumpulkan data pribadi sensitif siswa/guru.</small>
        </div>

        <h2 style="margin-top:24px;">Pilih Metode Pembayaran</h2>

        <div class="form-group" style="display:grid;gap:12px;">
            <label style="display:flex;align-items:flex-start;gap:10px;padding:14px;border:1px solid var(--border);border-radius:10px;cursor:pointer;background:#fcfefd;font-weight:500;">
                <input type="radio" name="metode" value="qris" checked style="margin-top:4px;">
                <div>
                    <strong>Simulasi QRIS Koperasi</strong><br>
                    <small style="color:var(--muted);">Pembayaran digital simulasi menggunakan kode QR (status dapat diuji: berhasil/gagal).</small>
                </div>
            </label>

            <label style="display:flex;align-items:flex-start;gap:10px;padding:14px;border:1px solid var(--border);border-radius:10px;cursor:pointer;background:#fcfefd;font-weight:500;">
                <input type="radio" name="metode" value="tunai" style="margin-top:4px;">
                <div>
                    <strong>Tunai di Koperasi (Bayar di Tempat)</strong><br>
                    <small style="color:var(--muted);">Pesanan dicatat dan pembayaran dilakukan langsung ke pengelola koperasi.</small>
                </div>
            </label>
        </div>

        <div id="metode-info" class="alert alert-info" style="font-size:0.9rem;"></div>

        <button type="submit" class="btn btn-primary btn-block">Buat Pesanan &amp; Lanjut ke Pembayaran</button>
    </form>

    <aside class="card">
        <h2 style="margin-top:0;">Ringkasan Pesanan</h2>
        <div class="table-wrap" style="margin-bottom:16px;">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): ?>
                        <tr>
                            <td>
                                <?= e($row['product']['nama_produk']) ?><br>
                                <small style="color:var(--muted);"><?= rupiah($row['product']['harga']) ?></small>
                            </td>
                            <td><?= (int) $row['qty'] ?></td>
                            <td><?= rupiah($row['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="display:flex;justify-content:space-between;font-size:1.18rem;">
            <strong>Total Pembayaran</strong>
            <strong style="color:var(--primary);"><?= rupiah($grandTotal) ?></strong>
        </div>
    </aside>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
