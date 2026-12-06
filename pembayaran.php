<?php
require_once __DIR__ . '/includes/init.php';
require_login('login.php');

$orderId = (int) ($_GET['order_id'] ?? 0);
if ($orderId <= 0) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    header('Location: riwayat-pesanan.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT o.*, u.nama AS nama_pembeli, u.username,
           p.id AS payment_id, p.metode, p.status AS payment_status, p.jumlah_bayar, p.tanggal_bayar
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN payments p ON o.id = p.order_id
    WHERE o.id = ?
    LIMIT 1
");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    header('Location: riwayat-pesanan.php');
    exit;
}

if ((int) $order['user_id'] !== (int) $_SESSION['user_id'] && !is_admin()) {
    set_flash('error', 'Akses ditolak. Anda tidak memiliki izin melihat pesanan milik akun lain.');
    header('Location: riwayat-pesanan.php');
    exit;
}

$stmtItems = $pdo->prepare("
    SELECT oi.*, pr.nama_produk
    FROM order_items oi
    JOIN products pr ON oi.product_id = pr.id
    WHERE oi.order_id = ?
");
$stmtItems->execute([$orderId]);
$items = $stmtItems->fetchAll();

$orderBadge = status_order_badge($order['status']);
$payBadge = status_payment_badge($order['payment_status'] ?? 'menunggu');
$kodeOrder = format_kode_order($orderId);

$pageTitle = 'Pembayaran ' . $kodeOrder . ' - Koperasi ' . APP_SCHOOL_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<div class="section-header">
    <div>
        <h1>Detail &amp; Simulasi Pembayaran</h1>
        <small style="color:var(--muted);">Kode Pesanan: <strong><?= e($kodeOrder) ?></strong> • <?= e($order['tanggal_pesanan']) ?></small>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="riwayat-pesanan.php" class="btn btn-outline btn-sm">Riwayat Pesanan</a>
        <?php if (($order['payment_status'] ?? '') === 'berhasil'): ?>
            <a href="struk.php?order_id=<?= $orderId ?>" class="btn btn-primary btn-sm">Lihat / Cetak Struk</a>
        <?php endif; ?>
    </div>
</div>

<div class="grid-checkout">
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
            <div>
                <span style="color:var(--muted);font-size:0.86rem;">Status Pesanan:</span><br>
                <span class="badge <?= e($orderBadge['class']) ?>"><?= e($orderBadge['label']) ?></span>
            </div>
            <div>
                <span style="color:var(--muted);font-size:0.86rem;">Status Pembayaran:</span><br>
                <span class="badge <?= e($payBadge['class']) ?>"><?= e($payBadge['label']) ?></span>
            </div>
            <div>
                <span style="color:var(--muted);font-size:0.86rem;">Metode:</span><br>
                <strong><?= strtoupper(e($order['metode'] ?? 'tunai')) ?></strong>
            </div>
        </div>

        <h3>Rincian Barang</h3>
        <div class="table-wrap" style="margin-bottom:16px;">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                        <tr>
                            <td><?= e($it['nama_produk']) ?></td>
                            <td><?= rupiah($it['harga']) ?></td>
                            <td><?= (int) $it['jumlah'] ?></td>
                            <td><strong><?= rupiah($it['subtotal']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="display:flex;justify-content:space-between;font-size:1.2rem;">
            <strong>Total Tagihan</strong>
            <strong style="color:var(--primary);"><?= rupiah($order['total_harga']) ?></strong>
        </div>
    </div>

    <aside class="card">
        <?php if (($order['payment_status'] ?? 'menunggu') === 'menunggu'): ?>
            <?php if (($order['metode'] ?? '') === 'qris'): ?>
                <div class="qris-box">
                    <span class="badge badge-info">SIMULASI QRIS PEMBAYARAN</span>
                    <h2 style="margin:10px 0 4px;">Scan QRIS Koperasi</h2>
                    <small style="color:var(--muted);">Koperasi Sekolah <?= e(APP_SCHOOL_NAME) ?></small>

                    <div class="qris-svg">
                        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" aria-label="QR Code Simulasi">
                            <rect width="100" height="100" fill="#fff"/>
                            <rect x="6" y="6" width="24" height="24" fill="none" stroke="#111" stroke-width="4"/>
                            <rect x="13" y="13" width="10" height="10" fill="#111"/>
                            <rect x="70" y="6" width="24" height="24" fill="none" stroke="#111" stroke-width="4"/>
                            <rect x="77" y="13" width="10" height="10" fill="#111"/>
                            <rect x="6" y="70" width="24" height="24" fill="none" stroke="#111" stroke-width="4"/>
                            <rect x="13" y="77" width="10" height="10" fill="#111"/>
                            <rect x="38" y="8" width="6" height="6" fill="#111"/>
                            <rect x="50" y="8" width="10" height="6" fill="#111"/>
                            <rect x="38" y="20" width="12" height="6" fill="#111"/>
                            <rect x="56" y="20" width="6" height="12" fill="#111"/>
                            <rect x="8" y="38" width="10" height="6" fill="#111"/>
                            <rect x="24" y="38" width="8" height="12" fill="#111"/>
                            <rect x="38" y="38" width="24" height="24" rx="4" fill="#176b45"/>
                            <text x="50" y="53" text-anchor="middle" fill="#fff" font-size="7" font-weight="bold" font-family="Arial">QRIS</text>
                            <rect x="68" y="38" width="8" height="10" fill="#111"/>
                            <rect x="82" y="38" width="10" height="6" fill="#111"/>
                            <rect x="74" y="54" width="18" height="8" fill="#111"/>
                            <rect x="10" y="52" width="14" height="8" fill="#111"/>
                            <rect x="38" y="68" width="10" height="8" fill="#111"/>
                            <rect x="54" y="70" width="8" height="14" fill="#111"/>
                            <rect x="68" y="70" width="12" height="8" fill="#111"/>
                            <rect x="84" y="72" width="10" height="20" fill="#111"/>
                            <rect x="38" y="84" width="18" height="8" fill="#111"/>
                            <rect x="64" y="86" width="14" height="6" fill="#111"/>
                        </svg>
                    </div>

                    <div style="font-size:1.3rem;font-weight:700;color:var(--primary);margin-bottom:6px;">
                        <?= rupiah($order['total_harga']) ?>
                    </div>
                    <p style="font-size:0.84rem;color:var(--muted);margin-top:0;">
                        Kode Referensi Simulasi: <strong><?= e($kodeOrder) ?>-QR</strong><br>
                        <em>Ini adalah simulasi pembayaran digital untuk demonstrasi proyek kuliah (bukan transaksi uang sungguhan).</em>
                    </p>

                    <div style="display:grid;gap:10px;margin-top:16px;">
                        <form action="proses/pembayaran-proses.php" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= $orderId ?>">
                            <input type="hidden" name="action" value="bayar_berhasil">
                            <button type="submit" class="btn btn-primary btn-block">Simulasikan Bayar Berhasil</button>
                        </form>
                        <form action="proses/pembayaran-proses.php" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= $orderId ?>">
                            <input type="hidden" name="action" value="bayar_gagal">
                            <button type="submit" class="btn btn-danger btn-block" data-confirm="Tandai pembayaran simulasi gagal dan batalkan pesanan?">
                                Simulasikan Bayar Gagal
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <h2 style="margin-top:0;">Pembayaran Tunai di Koperasi</h2>
                <p style="color:var(--muted);font-size:0.93rem;">
                    Tunjukkan kode pesanan <strong><?= e($kodeOrder) ?></strong> kepada petugas koperasi dan bayarkan nominal
                    <strong><?= rupiah($order['total_harga']) ?></strong> secara tunai.
                </p>

                <div style="display:grid;gap:10px;margin-top:16px;">
                    <form action="proses/pembayaran-proses.php" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="order_id" value="<?= $orderId ?>">
                        <input type="hidden" name="action" value="bayar_berhasil">
                        <button type="submit" class="btn btn-primary btn-block">Konfirmasi Bayar Tunai (Simulasi)</button>
                    </form>
                    <form action="proses/pembayaran-proses.php" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="order_id" value="<?= $orderId ?>">
                        <input type="hidden" name="action" value="bayar_gagal">
                        <button type="submit" class="btn btn-danger btn-block" data-confirm="Batalkan pesanan ini?">
                            Batalkan Pesanan
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        <?php elseif (($order['payment_status'] ?? '') === 'berhasil'): ?>
            <div class="alert alert-success" style="margin-bottom:14px;">
                <strong>Pembayaran Berhasil!</strong><br>
                Waktu bayar: <?= e($order['tanggal_bayar']) ?>
            </div>
            <p style="font-size:0.92rem;color:var(--muted);">
                Stok produk telah otomatis dikurangi dan transaksi tercatat ke laporan harian koperasi.
            </p>
            <a href="struk.php?order_id=<?= $orderId ?>" class="btn btn-primary btn-block">Cetak Struk Transaksi</a>
        <?php else: ?>
            <div class="alert alert-danger" style="margin-bottom:14px;">
                <strong>Pembayaran Gagal / Pesanan Dibatalkan</strong>
            </div>
            <p style="font-size:0.92rem;color:var(--muted);">
                Pesanan ini dibatalkan sehingga stok produk tidak berkurang. Anda dapat membuat pesanan baru dari katalog.
            </p>
            <a href="produk.php" class="btn btn-outline btn-block">Kembali ke Katalog</a>
        <?php endif; ?>
    </aside>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
