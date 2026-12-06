<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

// Proses aksi admin (update status atau catat transaksi kasir langsung) sebelum output HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'update_status') {
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $orderStatus = $_POST['order_status'] ?? '';
        $paymentStatus = $_POST['payment_status'] ?? '';

        $res = sync_order_and_payment($pdo, $orderId, $orderStatus, $paymentStatus);
        set_flash($res['ok'] ? 'success' : 'error', $res['message']);
        header('Location: transaksi.php');
        exit;
    }

    if ($action === 'kasir_langsung') {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));
        $metode = $_POST['metode'] ?? 'tunai';
        if (!in_array($metode, ['tunai', 'qris'], true)) {
            $metode = 'tunai';
        }

        try {
            $pdo->beginTransaction();
            $stmtProd = $pdo->prepare("SELECT id, nama_produk, harga, stok FROM products WHERE id = ? FOR UPDATE");
            $stmtProd->execute([$productId]);
            $prod = $stmtProd->fetch();

            if (!$prod) {
                throw new RuntimeException('Produk tidak ditemukan.');
            }
            if ((int) $prod['stok'] < $qty) {
                throw new RuntimeException('Stok "' . $prod['nama_produk'] . '" tidak mencukupi (sisa ' . (int) $prod['stok'] . ').');
            }

            $total = (float) $prod['harga'] * $qty;

            $stmtOrd = $pdo->prepare("INSERT INTO orders (user_id, total_harga, status) VALUES (?, ?, 'selesai')");
            $stmtOrd->execute([(int) $_SESSION['user_id'], $total]);
            $orderId = (int) $pdo->lastInsertId();

            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, jumlah, harga, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmtItem->execute([$orderId, $productId, $qty, $prod['harga'], $total]);

            $stmtPay = $pdo->prepare("INSERT INTO payments (order_id, metode, status, jumlah_bayar, tanggal_bayar) VALUES (?, ?, 'berhasil', ?, NOW())");
            $stmtPay->execute([$orderId, $metode, $total]);

            $pdo->prepare("UPDATE products SET stok = stok - ? WHERE id = ?")->execute([$qty, $productId]);
            $pdo->prepare("INSERT INTO stock_logs (product_id, perubahan, keterangan) VALUES (?, ?, ?)")
                ->execute([$productId, -$qty, 'Penjualan kasir langsung ' . format_kode_order($orderId)]);

            $pdo->commit();
            set_flash('success', 'Penjualan langsung ' . format_kode_order($orderId) . ' berhasil dicatat.');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            set_flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Gagal mencatat penjualan langsung.');
        }
        header('Location: transaksi.php');
        exit;
    }
}

$filterStatus = $_GET['status'] ?? '';
$filterMetode = $_GET['metode'] ?? '';

$where = [];
$params = [];
if (in_array($filterStatus, ['menunggu', 'diproses', 'selesai', 'dibatalkan'], true)) {
    $where[] = "o.status = ?";
    $params[] = $filterStatus;
}
if (in_array($filterMetode, ['tunai', 'qris'], true)) {
    $where[] = "p.metode = ?";
    $params[] = $filterMetode;
}

$sql = "
    SELECT o.*, u.nama AS nama_pembeli, p.metode, p.status AS payment_status, p.tanggal_bayar
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN payments p ON o.id = p.order_id
";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY o.id DESC LIMIT 50";

$stmtOrders = $pdo->prepare($sql);
$stmtOrders->execute($params);
$orders = $stmtOrders->fetchAll();

// Ambil item per order untuk ringkasan
$itemsByOrder = [];
if (!empty($orders)) {
    $orderIds = array_map(fn ($o) => (int) $o['id'], $orders);
    $ph = implode(',', array_fill(0, count($orderIds), '?'));
    $stmtItems = $pdo->prepare("
        SELECT oi.order_id, oi.jumlah, pr.nama_produk
        FROM order_items oi
        JOIN products pr ON oi.product_id = pr.id
        WHERE oi.order_id IN ($ph)
    ");
    $stmtItems->execute($orderIds);
    foreach ($stmtItems->fetchAll() as $row) {
        $itemsByOrder[(int) $row['order_id']][] = $row['nama_produk'] . ' (x' . (int) $row['jumlah'] . ')';
    }
}

$availableProducts = $pdo->query("SELECT id, nama_produk, harga, stok FROM products WHERE stok > 0 ORDER BY nama_produk ASC")->fetchAll();

$pageTitle = 'Manajemen Transaksi & Kasir';
require_once __DIR__ . '/../includes/admin-header.php';
?>

<div class="card" id="kasir" style="margin-bottom:24px;">
    <h2 style="margin-top:0;font-size:1.2rem;color:var(--primary);">Catat Penjualan Langsung di Koperasi (Kasir)</h2>
    <p style="color:var(--muted);margin-top:0;font-size:0.9rem;">
        Untuk pembelian langsung oleh siswa/guru di meja koperasi agar tercatat otomatis ke database dan mengurangi stok.
    </p>

    <?php if (empty($availableProducts)): ?>
        <div class="alert alert-warning" style="margin-bottom:0;">
            Semua stok produk sedang habis. Silakan tambah stok di <a href="stok.php">Manajemen Stok</a>.
        </div>
    <?php else: ?>
        <form method="POST" class="kasir-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="kasir_langsung">

            <div class="form-group" style="margin-bottom:0;">
                <label for="kasir_product">Produk</label>
                <select id="kasir_product" name="product_id" class="form-control" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php foreach ($availableProducts as $ap): ?>
                        <option value="<?= (int) $ap['id'] ?>">
                            <?= e($ap['nama_produk']) ?> — <?= rupiah($ap['harga']) ?> (Stok: <?= (int) $ap['stok'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label for="kasir_qty">Jumlah</label>
                <input type="number" id="kasir_qty" name="qty" class="form-control" value="1" min="1" required>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label for="kasir_metode">Metode Bayar</label>
                <select id="kasir_metode" name="metode" class="form-control">
                    <option value="tunai">Tunai</option>
                    <option value="qris">QRIS Simulasi</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="height:44px;">Catat Penjualan</button>
        </form>
    <?php endif; ?>
</div>

<form method="GET" class="filter-bar">
    <select name="status">
        <option value="">Semua Status Pesanan</option>
        <option value="menunggu" <?= $filterStatus === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
        <option value="diproses" <?= $filterStatus === 'diproses' ? 'selected' : '' ?>>Diproses</option>
        <option value="selesai" <?= $filterStatus === 'selesai' ? 'selected' : '' ?>>Selesai</option>
        <option value="dibatalkan" <?= $filterStatus === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
    </select>

    <select name="metode">
        <option value="">Semua Metode Pembayaran</option>
        <option value="tunai" <?= $filterMetode === 'tunai' ? 'selected' : '' ?>>Tunai</option>
        <option value="qris" <?= $filterMetode === 'qris' ? 'selected' : '' ?>>QRIS</option>
    </select>

    <button type="submit" class="btn btn-primary">Filter</button>
    <?php if ($filterStatus !== '' || $filterMetode !== ''): ?>
        <a href="transaksi.php" class="btn btn-outline">Reset</a>
    <?php endif; ?>
</form>

<div class="card">
    <h2 style="margin-top:0;font-size:1.2rem;">Daftar Transaksi Pembelian</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pembeli &amp; Item</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status Saat Ini</th>
                    <th>Perbarui Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="6">Belum ada transaksi sesuai filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $ord): ?>
                        <?php
                        $oid = (int) $ord['id'];
                        $ob = status_order_badge($ord['status']);
                        $pb = status_payment_badge($ord['payment_status'] ?? 'menunggu');
                        $itemText = implode(', ', $itemsByOrder[$oid] ?? ['-']);
                        ?>
                        <tr>
                            <td>
                                <strong><?= e(format_kode_order($oid)) ?></strong><br>
                                <small style="color:var(--muted);"><?= e($ord['tanggal_pesanan']) ?></small>
                            </td>
                            <td>
                                <strong><?= e($ord['nama_pembeli']) ?></strong><br>
                                <small style="color:var(--muted);"><?= e($itemText) ?></small>
                            </td>
                            <td><strong><?= rupiah($ord['total_harga']) ?></strong></td>
                            <td>
                                <?= strtoupper(e($ord['metode'] ?? 'tunai')) ?><br>
                                <span class="badge <?= e($pb['class']) ?>"><?= e($pb['label']) ?></span>
                            </td>
                            <td><span class="badge <?= e($ob['class']) ?>"><?= e($ob['label']) ?></span></td>
                            <td>
                                <form method="POST" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="order_id" value="<?= $oid ?>">

                                    <select name="order_status" class="form-control" style="width:125px;padding:6px;">
                                        <option value="menunggu" <?= $ord['status'] === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                        <option value="diproses" <?= $ord['status'] === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                        <option value="selesai" <?= $ord['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                        <option value="dibatalkan" <?= $ord['status'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                                    </select>

                                    <select name="payment_status" class="form-control" style="width:125px;padding:6px;">
                                        <option value="menunggu" <?= ($ord['payment_status'] ?? '') === 'menunggu' ? 'selected' : '' ?>>Bayar Menunggu</option>
                                        <option value="berhasil" <?= ($ord['payment_status'] ?? '') === 'berhasil' ? 'selected' : '' ?>>Bayar Berhasil</option>
                                        <option value="gagal" <?= ($ord['payment_status'] ?? '') === 'gagal' ? 'selected' : '' ?>>Bayar Gagal</option>
                                    </select>

                                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                    <?php if (($ord['payment_status'] ?? '') === 'berhasil' && $ord['status'] !== 'dibatalkan'): ?>
                                        <a href="../struk.php?order_id=<?= $oid ?>" class="btn btn-outline btn-sm">Struk</a>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
