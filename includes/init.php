<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(403);
    exit('Akses langsung ditolak.');
}

date_default_timezone_set('Asia/Makassar');

if (!defined('APP_SCHOOL_NAME')) {
    define('APP_SCHOOL_NAME', 'SMKS Kristen 1 Tomohon');
}

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

require_once __DIR__ . '/../config/database.php';
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

if (!defined('BASE_URL')) {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    if (strpos($scriptName, '/admin/') !== false) {
        define('BASE_URL', '..');
    } elseif (strpos($scriptName, '/proses/') !== false) {
        define('BASE_URL', '..');
    } else {
        define('BASE_URL', '.');
    }
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah(float|int|string $amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function format_kode_order(int $orderId): string
{
    return 'KOP-' . str_pad((string) $orderId, 5, '0', STR_PAD_LEFT);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        set_flash('error', 'Sesi formulir tidak valid atau kedaluwarsa. Silakan coba lagi.');
        $fallback = BASE_URL . '/index.php';
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $host = $_SERVER['HTTP_HOST'] ?? '';
        if ($referer !== '' && $host !== '' && parse_url($referer, PHP_URL_HOST) === $host) {
            $back = $referer;
        } else {
            $back = $fallback;
        }
        header('Location: ' . $back);
        exit;
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_logged_in() && in_array($_SESSION['role'] ?? '', ['admin', 'petugas'], true);
}

function require_login(string $redirect = 'login.php'): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
        header('Location: ' . BASE_URL . '/' . ltrim($redirect, '/'));
        exit;
    }
}

function require_admin(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Silakan masuk sebagai admin atau petugas koperasi.');
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
    if (!is_admin()) {
        set_flash('error', 'Akses ditolak. Halaman ini hanya untuk pengelola koperasi.');
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

function cart_items(): array
{
    return $_SESSION['cart'] ?? [];
}

function cart_count(): int
{
    $total = 0;
    foreach (cart_items() as $qty) {
        $total += (int) $qty;
    }
    return $total;
}

function product_image_url(?string $gambar, string $namaProduk = ''): string
{
    $gambar = basename(trim((string) $gambar));
    if ($gambar !== '' && $gambar !== '.' && $gambar !== '..') {
        $candidate = __DIR__ . '/../images/' . $gambar;
        if (is_file($candidate)) {
            return BASE_URL . '/images/' . rawurlencode($gambar);
        }
    }

    $lower = strtolower($namaProduk);
    $map = [
        'aqua' => 'aqua.svg',
        'air' => 'aqua.svg',
        'oreo' => 'oreo.svg',
        'superstar' => 'superstar.svg',
        'roti' => 'roti.svg',
        'wifi' => 'voucher-wifi.svg',
        'voucher' => 'voucher-wifi.svg',
    ];
    foreach ($map as $keyword => $file) {
        if (strpos($lower, $keyword) !== false && is_file(__DIR__ . '/../images/' . $file)) {
            return BASE_URL . '/images/' . $file;
        }
    }

    return BASE_URL . '/images/default-produk.svg';
}

function status_order_badge(string $status): array
{
    return match ($status) {
        'menunggu' => ['label' => 'Menunggu', 'class' => 'badge-warning'],
        'diproses' => ['label' => 'Diproses', 'class' => 'badge-info'],
        'selesai' => ['label' => 'Selesai', 'class' => 'badge-success'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'badge-danger'],
        default => ['label' => ucfirst($status), 'class' => 'badge-neutral'],
    };
}

function status_payment_badge(string $status): array
{
    return match ($status) {
        'menunggu' => ['label' => 'Menunggu Bayar', 'class' => 'badge-warning'],
        'berhasil' => ['label' => 'Berhasil', 'class' => 'badge-success'],
        'gagal' => ['label' => 'Gagal', 'class' => 'badge-danger'],
        default => ['label' => ucfirst($status), 'class' => 'badge-neutral'],
    };
}

/**
 * Sinkronisasi status pesanan, status pembayaran, dan stok barang secara atomik.
 * Stok hanya berkurang saat pembayaran menjadi 'berhasil' pertama kali,
 * dan dikembalikan jika pesanan/pembayaran yang sudah 'berhasil' dibatalkan/gagal.
 */
function sync_order_and_payment(
    PDO $pdo,
    int $orderId,
    string $targetOrderStatus,
    string $targetPaymentStatus,
    bool $onlyFromPending = false
): array {
    $allowedOrder = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];
    $allowedPayment = ['menunggu', 'berhasil', 'gagal'];

    if (!in_array($targetOrderStatus, $allowedOrder, true) || !in_array($targetPaymentStatus, $allowedPayment, true)) {
        return ['ok' => false, 'message' => 'Status pesanan atau pembayaran tidak valid.'];
    }

    // Jaga konsistensi antara status pesanan dan status pembayaran
    if ($targetOrderStatus === 'dibatalkan') {
        $targetPaymentStatus = 'gagal';
    } elseif ($targetPaymentStatus === 'gagal') {
        $targetOrderStatus = 'dibatalkan';
    } elseif ($targetOrderStatus === 'selesai' && $targetPaymentStatus === 'menunggu') {
        $targetPaymentStatus = 'berhasil';
    } elseif ($targetPaymentStatus === 'berhasil' && $targetOrderStatus === 'menunggu') {
        $targetOrderStatus = 'diproses';
    }

    $ownTx = !$pdo->inTransaction();
    try {
        if ($ownTx) {
            $pdo->beginTransaction();
        }

        $stmtOrder = $pdo->prepare("SELECT * FROM orders WHERE id = ? FOR UPDATE");
        $stmtOrder->execute([$orderId]);
        $order = $stmtOrder->fetch();

        if (!$order) {
            if ($ownTx) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }

        $stmtPay = $pdo->prepare("SELECT * FROM payments WHERE order_id = ? FOR UPDATE");
        $stmtPay->execute([$orderId]);
        $payment = $stmtPay->fetch();

        if (!$payment) {
            if ($ownTx) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'message' => 'Data pembayaran tidak ditemukan.'];
        }

        $currentPaymentStatus = $payment['status'];
        if ($onlyFromPending && !($currentPaymentStatus === 'menunggu' && $order['status'] !== 'dibatalkan')) {
            if ($ownTx) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'message' => 'Status pembayaran pesanan ini sudah diproses sebelumnya.'];
        }
        $kodeOrder = format_kode_order($orderId);

        $stmtItems = $pdo->prepare("SELECT product_id, jumlah FROM order_items WHERE order_id = ?");
        $stmtItems->execute([$orderId]);
        $items = $stmtItems->fetchAll();

        // Jika berpindah dari belum berhasil -> berhasil: cek dan kurangi stok
        if ($currentPaymentStatus !== 'berhasil' && $targetPaymentStatus === 'berhasil' && $targetOrderStatus !== 'dibatalkan') {
            $stmtLockProd = $pdo->prepare("SELECT id, nama_produk, stok FROM products WHERE id = ? FOR UPDATE");
            $stmtUpdateStok = $pdo->prepare("UPDATE products SET stok = stok - ? WHERE id = ?");
            $stmtLog = $pdo->prepare("INSERT INTO stock_logs (product_id, perubahan, keterangan) VALUES (?, ?, ?)");

            foreach ($items as $item) {
                $stmtLockProd->execute([$item['product_id']]);
                $prod = $stmtLockProd->fetch();
                if (!$prod || (int) $prod['stok'] < (int) $item['jumlah']) {
                    if ($ownTx) {
                        $pdo->rollBack();
                    }
                    $nama = $prod['nama_produk'] ?? ('ID ' . $item['product_id']);
                    return ['ok' => false, 'message' => "Stok produk \"{$nama}\" tidak mencukupi untuk menyelesaikan transaksi."];
                }
                $stmtUpdateStok->execute([$item['jumlah'], $item['product_id']]);
                $stmtLog->execute([
                    $item['product_id'],
                    -1 * (int) $item['jumlah'],
                    "Penjualan transaksi {$kodeOrder}"
                ]);
            }
        }

        // Jika sebelumnya sudah berhasil lalu dibatalkan atau gagal: kembalikan stok
        if ($currentPaymentStatus === 'berhasil' && ($targetPaymentStatus !== 'berhasil' || $targetOrderStatus === 'dibatalkan')) {
            $stmtRestore = $pdo->prepare("UPDATE products SET stok = stok + ? WHERE id = ?");
            $stmtLog = $pdo->prepare("INSERT INTO stock_logs (product_id, perubahan, keterangan) VALUES (?, ?, ?)");

            foreach ($items as $item) {
                $stmtRestore->execute([$item['jumlah'], $item['product_id']]);
                $stmtLog->execute([
                    $item['product_id'],
                    (int) $item['jumlah'],
                    "Pengembalian stok pembatalan {$kodeOrder}"
                ]);
            }

            if ($targetOrderStatus === 'dibatalkan' && $targetPaymentStatus === 'berhasil') {
                $targetPaymentStatus = 'gagal';
            }
        }

        $tanggalBayar = $payment['tanggal_bayar'];
        if ($targetPaymentStatus === 'berhasil' && empty($tanggalBayar)) {
            $tanggalBayar = date('Y-m-d H:i:s');
        } elseif ($targetPaymentStatus !== 'berhasil') {
            $tanggalBayar = null;
        }

        $updOrder = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $updOrder->execute([$targetOrderStatus, $orderId]);

        $updPay = $pdo->prepare("UPDATE payments SET status = ?, tanggal_bayar = ? WHERE id = ?");
        $updPay->execute([$targetPaymentStatus, $tanggalBayar, $payment['id']]);

        if ($ownTx) {
            $pdo->commit();
        }

        return ['ok' => true, 'message' => "Status pesanan {$kodeOrder} berhasil diperbarui."];
    } catch (Throwable $e) {
        if ($ownTx && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['ok' => false, 'message' => 'Terjadi kesalahan saat memperbarui transaksi.'];
    }
}
