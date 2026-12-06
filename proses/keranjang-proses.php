<?php
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../keranjang.php');
    exit;
}

verify_csrf();

function sanitize_cart_redirect(string $redirect): string
{
    $fallback = '../keranjang.php';
    $redirect = trim($redirect);
    if ($redirect === '') {
        return $fallback;
    }

    if (
        str_contains($redirect, "\r") ||
        str_contains($redirect, "\n") ||
        str_contains($redirect, "\0") ||
        str_contains($redirect, '://') ||
        str_contains($redirect, '//') ||
        str_contains($redirect, '\\') ||
        str_contains($redirect, '#')
    ) {
        return $fallback;
    }

    $parts = explode('?', $redirect, 2);
    $rawPath = $parts[0];
    $query = $parts[1] ?? '';

    $allowedPages = ['index.php', 'produk.php', 'keranjang.php', 'detail-produk.php'];
    $page = str_starts_with($rawPath, '../') ? substr($rawPath, 3) : $rawPath;

    if (!in_array($page, $allowedPages, true)) {
        return $fallback;
    }

    $normalizedPath = '../' . $page;
    if ($query === '') {
        return $normalizedPath;
    }

    parse_str($query, $params);
    if (empty($params)) {
        return $fallback;
    }

    if ($page === 'detail-produk.php') {
        if (
            count($params) !== 1 ||
            !isset($params['id']) ||
            !is_string($params['id']) ||
            !ctype_digit($params['id']) ||
            (int) $params['id'] <= 0
        ) {
            return $fallback;
        }
        return $normalizedPath . '?id=' . (int) $params['id'];
    }

    if ($page === 'produk.php') {
        $allowedFilterKeys = ['q', 'kategori', 'stok'];
        $cleanParams = [];
        foreach ($params as $key => $val) {
            if (!in_array($key, $allowedFilterKeys, true) || !is_string($val)) {
                return $fallback;
            }
            if (preg_match('/[\r\n\0]/', $val)) {
                return $fallback;
            }
            if ($key === 'kategori' && $val !== '' && !ctype_digit($val)) {
                return $fallback;
            }
            if ($key === 'stok' && !in_array($val, ['', 'semua', 'tersedia', 'menipis'], true)) {
                return $fallback;
            }
            $cleanParams[$key] = $val;
        }
        return $normalizedPath . '?' . http_build_query($cleanParams);
    }

    return $fallback;
}

$action = $_POST['action'] ?? '';
$rawRedirect = is_string($_POST['redirect'] ?? null) ? $_POST['redirect'] : '../keranjang.php';
$redirect = sanitize_cart_redirect($rawRedirect);

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action === 'add') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    $qty = max(1, (int) ($_POST['qty'] ?? 1));

    $stmt = $pdo->prepare("SELECT id, nama_produk, stok FROM products WHERE id = ? LIMIT 1");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        set_flash('error', 'Produk tidak ditemukan.');
        header('Location: ../produk.php');
        exit;
    }

    $currentQty = (int) ($_SESSION['cart'][$productId] ?? 0);
    $newQty = $currentQty + $qty;

    if ((int) $product['stok'] <= 0) {
        set_flash('warning', 'Stok produk "' . $product['nama_produk'] . '" sedang habis.');
        header('Location: ' . $redirect);
        exit;
    }

    if ($newQty > (int) $product['stok']) {
        $newQty = (int) $product['stok'];
        set_flash('warning', 'Jumlah untuk "' . $product['nama_produk'] . '" disesuaikan ke batas stok tersedia (' . $newQty . ').');
    } else {
        set_flash('success', '"' . $product['nama_produk'] . '" ditambahkan ke keranjang.');
    }

    $_SESSION['cart'][$productId] = $newQty;
    header('Location: ' . $redirect);
    exit;
}

if ($action === 'update') {
    $quantities = $_POST['qty'] ?? [];
    if (is_array($quantities)) {
        $stmt = $pdo->prepare("SELECT id, nama_produk, stok FROM products WHERE id = ? LIMIT 1");
        foreach ($quantities as $pid => $qtyVal) {
            $pid = (int) $pid;
            $qty = (int) $qtyVal;
            if ($qty <= 0) {
                unset($_SESSION['cart'][$pid]);
                continue;
            }
            $stmt->execute([$pid]);
            $prod = $stmt->fetch();
            if (!$prod || (int) $prod['stok'] <= 0) {
                unset($_SESSION['cart'][$pid]);
                continue;
            }
            $_SESSION['cart'][$pid] = min($qty, (int) $prod['stok']);
        }
        set_flash('success', 'Keranjang belanja berhasil diperbarui.');
    }
    header('Location: ../keranjang.php');
    exit;
}

if ($action === 'remove') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    unset($_SESSION['cart'][$productId]);
    set_flash('info', 'Produk dihapus dari keranjang.');
    header('Location: ../keranjang.php');
    exit;
}

if ($action === 'clear') {
    $_SESSION['cart'] = [];
    set_flash('info', 'Keranjang belanja dikosongkan.');
    header('Location: ../keranjang.php');
    exit;
}

header('Location: ../keranjang.php');
exit;
