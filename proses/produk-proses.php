<?php
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/produk.php');
    exit;
}

require_admin();
verify_csrf();

$action = $_POST['action'] ?? '';

function category_exists(PDO $pdo, int $categoryId): bool
{
    $stmt = $pdo->prepare("SELECT 1 FROM categories WHERE id = ? LIMIT 1");
    $stmt->execute([$categoryId]);
    return (bool) $stmt->fetchColumn();
}

function handle_product_image_upload(string $presetImage = '', string $existingImage = ''): string
{
    if (isset($_FILES['gambar_file']) && is_string($_FILES['gambar_file']['name'] ?? null) && $_FILES['gambar_file']['name'] !== '') {
        $uploadError = (int) ($_FILES['gambar_file']['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError !== UPLOAD_ERR_OK) {
            $errorMessage = match ($uploadError) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran file gambar melebihi batas maksimal yang diizinkan server.',
                UPLOAD_ERR_PARTIAL => 'Unggahan file gambar terputus sebelum selesai. Silakan coba lagi.',
                UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara unggahan di server tidak tersedia.',
                UPLOAD_ERR_CANT_WRITE => 'Gagal menyimpan file gambar ke penyimpanan server.',
                UPLOAD_ERR_EXTENSION => 'Unggahan file gambar dihentikan oleh ekstensi server.',
                default => 'Gagal mengunggah file gambar. Silakan coba lagi.',
            };
            throw new RuntimeException($errorMessage);
        }

        $tmpName = $_FILES['gambar_file']['tmp_name'];
        $size = (int) $_FILES['gambar_file']['size'];
        if ($size > 2 * 1024 * 1024) {
            throw new RuntimeException('Ukuran file gambar maksimal 2 MB.');
        }

        $info = @getimagesize($tmpName);
        if ($info === false) {
            throw new RuntimeException('File yang diunggah harus berupa gambar JPG, PNG, atau WebP yang valid.');
        }

        $extMap = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
        ];
        $ext = $extMap[$info[2]] ?? null;
        if (!$ext) {
            throw new RuntimeException('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.');
        }

        $filename = 'prod-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = __DIR__ . '/../images/' . $filename;
        if (!move_uploaded_file($tmpName, $target)) {
            throw new RuntimeException('Gagal menyimpan file gambar.');
        }
        return $filename;
    }

    if ($presetImage !== '') {
        $allowedPresets = ['aqua.svg', 'oreo.svg', 'superstar.svg', 'roti.svg', 'voucher-wifi.svg', 'default-produk.svg'];
        if (in_array($presetImage, $allowedPresets, true)) {
            return $presetImage;
        }
    }

    return $existingImage;
}

if ($action === 'create_category') {
    $namaKat = trim($_POST['nama_kategori'] ?? '');
    if ($namaKat === '' || mb_strlen($namaKat) > 100) {
        set_flash('error', 'Nama kategori wajib diisi (maksimal 100 karakter).');
    } else {
        $cekKat = $pdo->prepare("SELECT id FROM categories WHERE LOWER(nama_kategori) = LOWER(?) LIMIT 1");
        $cekKat->execute([$namaKat]);
        if ($cekKat->fetch()) {
            set_flash('warning', 'Kategori "' . $namaKat . '" sudah tersedia.');
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (nama_kategori) VALUES (?)");
            $stmt->execute([$namaKat]);
            set_flash('success', 'Kategori "' . $namaKat . '" berhasil ditambahkan.');
        }
    }
    header('Location: ../admin/produk.php');
    exit;
}

if ($action === 'update_category') {
    $catId = (int) ($_POST['id'] ?? 0);
    $namaKat = trim($_POST['nama_kategori'] ?? '');

    if ($catId <= 0) {
        set_flash('error', 'ID kategori tidak valid.');
    } elseif ($namaKat === '' || mb_strlen($namaKat) > 100) {
        set_flash('error', 'Nama kategori wajib diisi (maksimal 100 karakter).');
    } else {
        $cekAda = $pdo->prepare("SELECT id FROM categories WHERE id = ? LIMIT 1");
        $cekAda->execute([$catId]);
        if (!$cekAda->fetch()) {
            set_flash('error', 'Kategori tidak ditemukan.');
        } else {
            $cekDup = $pdo->prepare("SELECT id FROM categories WHERE LOWER(nama_kategori) = LOWER(?) AND id != ? LIMIT 1");
            $cekDup->execute([$namaKat, $catId]);
            if ($cekDup->fetch()) {
                set_flash('warning', 'Kategori "' . $namaKat . '" sudah digunakan oleh kategori lain.');
            } else {
                $stmt = $pdo->prepare("UPDATE categories SET nama_kategori = ? WHERE id = ?");
                $stmt->execute([$namaKat, $catId]);
                set_flash('success', 'Kategori berhasil diperbarui menjadi "' . $namaKat . '".');
            }
        }
    }
    header('Location: ../admin/produk.php');
    exit;
}

if ($action === 'delete_category') {
    $catId = (int) ($_POST['id'] ?? 0);
    if ($catId <= 0) {
        set_flash('error', 'ID kategori tidak valid.');
        header('Location: ../admin/produk.php');
        exit;
    }

    try {
        $pdo->beginTransaction();

        $cekAda = $pdo->prepare("SELECT id, nama_kategori FROM categories WHERE id = ? FOR UPDATE");
        $cekAda->execute([$catId]);
        $kat = $cekAda->fetch();

        if (!$kat) {
            $pdo->rollBack();
            set_flash('error', 'Kategori tidak ditemukan.');
            header('Location: ../admin/produk.php');
            exit;
        }

        $cekDipakai = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $cekDipakai->execute([$catId]);
        $jumlahProduk = (int) $cekDipakai->fetchColumn();

        if ($jumlahProduk > 0) {
            $pdo->rollBack();
            set_flash('warning', 'Kategori "' . $kat['nama_kategori'] . '" masih digunakan oleh ' . $jumlahProduk . ' produk. Pindahkan produk ke kategori lain terlebih dahulu sebelum menghapus kategori ini.');
            header('Location: ../admin/produk.php');
            exit;
        }

        $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$catId]);
        $pdo->commit();
        set_flash('success', 'Kategori "' . $kat['nama_kategori'] . '" berhasil dihapus.');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        set_flash('error', 'Gagal menghapus kategori.');
    }

    header('Location: ../admin/produk.php');
    exit;
}

if ($action === 'create_product') {
    $nama = trim($_POST['nama_produk'] ?? '');
    $rawCategory = trim((string) ($_POST['category_id'] ?? ''));
    $categoryId = ($rawCategory === '' || $rawCategory === '0')
        ? null
        : (ctype_digit($rawCategory) ? (int) $rawCategory : -1);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga = (float) ($_POST['harga'] ?? 0);
    $stok = max(0, (int) ($_POST['stok'] ?? 0));
    $preset = trim($_POST['gambar_preset'] ?? '');

    if ($nama === '' || mb_strlen($nama) > 150 || $harga <= 0) {
        set_flash('error', 'Nama produk wajib diisi (maksimal 150 karakter) dan harga harus lebih dari Rp 0.');
        header('Location: ../admin/tambah-produk.php');
        exit;
    }

    if ($categoryId !== null && ($categoryId <= 0 || !category_exists($pdo, $categoryId))) {
        set_flash('error', 'Kategori produk yang dipilih tidak valid atau tidak ditemukan.');
        header('Location: ../admin/tambah-produk.php');
        exit;
    }

    try {
        $gambar = handle_product_image_upload($preset, '');

        $pdo->beginTransaction();
        $stmt = $pdo->prepare("
            INSERT INTO products (category_id, nama_produk, deskripsi, harga, stok, gambar)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$categoryId, $nama, $deskripsi, $harga, $stok, $gambar]);
        $newId = (int) $pdo->lastInsertId();

        if ($stok > 0) {
            $log = $pdo->prepare("INSERT INTO stock_logs (product_id, perubahan, keterangan) VALUES (?, ?, ?)");
            $log->execute([$newId, $stok, 'Stok awal produk baru']);
        }
        $pdo->commit();

        set_flash('success', 'Produk "' . $nama . '" berhasil ditambahkan.');
        header('Location: ../admin/produk.php');
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        set_flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Gagal menyimpan produk.');
        header('Location: ../admin/tambah-produk.php');
        exit;
    }
}

if ($action === 'update_product') {
    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim($_POST['nama_produk'] ?? '');
    $rawCategory = trim((string) ($_POST['category_id'] ?? ''));
    $categoryId = ($rawCategory === '' || $rawCategory === '0')
        ? null
        : (ctype_digit($rawCategory) ? (int) $rawCategory : -1);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga = (float) ($_POST['harga'] ?? 0);
    $stok = max(0, (int) ($_POST['stok'] ?? 0));
    $preset = trim($_POST['gambar_preset'] ?? '');

    $stmtOld = $pdo->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
    $stmtOld->execute([$id]);
    $old = $stmtOld->fetch();

    if (!$old) {
        set_flash('error', 'Data produk tidak ditemukan.');
        header('Location: ../admin/produk.php');
        exit;
    }

    if ($nama === '' || mb_strlen($nama) > 150 || $harga <= 0) {
        set_flash('error', 'Nama produk wajib diisi (maksimal 150 karakter) dan harga harus lebih dari Rp 0.');
        header('Location: ../admin/edit-produk.php?id=' . $id);
        exit;
    }

    if ($categoryId !== null && ($categoryId <= 0 || !category_exists($pdo, $categoryId))) {
        set_flash('error', 'Kategori produk yang dipilih tidak valid atau tidak ditemukan.');
        header('Location: ../admin/edit-produk.php?id=' . $id);
        exit;
    }

    try {
        $gambar = handle_product_image_upload($preset, (string) ($old['gambar'] ?? ''));

        $pdo->beginTransaction();
        $stmt = $pdo->prepare("
            UPDATE products
            SET category_id = ?, nama_produk = ?, deskripsi = ?, harga = ?, stok = ?, gambar = ?
            WHERE id = ?
        ");
        $stmt->execute([$categoryId, $nama, $deskripsi, $harga, $stok, $gambar, $id]);

        $delta = $stok - (int) $old['stok'];
        if ($delta !== 0) {
            $log = $pdo->prepare("INSERT INTO stock_logs (product_id, perubahan, keterangan) VALUES (?, ?, ?)");
            $log->execute([$id, $delta, 'Penyesuaian stok saat edit produk']);
        }
        $pdo->commit();

        set_flash('success', 'Produk "' . $nama . '" berhasil diperbarui.');
        header('Location: ../admin/produk.php');
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        set_flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Gagal memperbarui produk.');
        header('Location: ../admin/edit-produk.php?id=' . $id);
        exit;
    }
}

if ($action === 'delete_product') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        set_flash('error', 'Produk tidak valid.');
        header('Location: ../admin/produk.php');
        exit;
    }

    try {
        $pdo->beginTransaction();

        $stmtProd = $pdo->prepare("SELECT id, gambar FROM products WHERE id = ? FOR UPDATE");
        $stmtProd->execute([$id]);
        $prod = $stmtProd->fetch();

        if (!$prod) {
            $pdo->rollBack();
            set_flash('error', 'Produk tidak ditemukan.');
            header('Location: ../admin/produk.php');
            exit;
        }

        $cekOrder = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
        $cekOrder->execute([$id]);

        if ((int) $cekOrder->fetchColumn() > 0) {
            $pdo->rollBack();
            set_flash('warning', 'Produk tidak dapat dihapus karena sudah ada dalam riwayat transaksi. Ubah stok menjadi 0 jika tidak dijual lagi.');
            header('Location: ../admin/produk.php');
            exit;
        }

        $pdo->prepare("DELETE FROM stock_logs WHERE product_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
        $pdo->commit();

        $oldImage = basename(trim((string) ($prod['gambar'] ?? '')));
        if (
            $oldImage !== '' &&
            str_starts_with($oldImage, 'prod-') &&
            !str_ends_with(strtolower($oldImage), '.svg')
        ) {
            $imagePath = __DIR__ . '/../images/' . $oldImage;
            if (is_file($imagePath)) {
                @unlink($imagePath);
            }
        }

        set_flash('success', 'Produk berhasil dihapus.');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        set_flash('error', 'Gagal menghapus produk.');
    }

    header('Location: ../admin/produk.php');
    exit;
}

if ($action === 'adjust_stock') {
    $id = (int) ($_POST['product_id'] ?? 0);
    $perubahan = (int) ($_POST['perubahan'] ?? 0);
    $keterangan = trim($_POST['keterangan'] ?? 'Pengecekan / pembaruan stok rutin');

    if ($id <= 0 || $perubahan === 0) {
        set_flash('error', 'Jumlah perubahan stok tidak boleh 0.');
        header('Location: ../admin/stok.php');
        exit;
    }

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("SELECT id, nama_produk, stok FROM products WHERE id = ? FOR UPDATE");
        $stmt->execute([$id]);
        $prod = $stmt->fetch();

        if (!$prod) {
            throw new RuntimeException('Produk tidak ditemukan.');
        }

        $newStok = (int) $prod['stok'] + $perubahan;
        if ($newStok < 0) {
            throw new RuntimeException('Stok tidak boleh menjadi negatif.');
        }

        $pdo->prepare("UPDATE products SET stok = ? WHERE id = ?")->execute([$newStok, $id]);
        $pdo->prepare("INSERT INTO stock_logs (product_id, perubahan, keterangan) VALUES (?, ?, ?)")
            ->execute([$id, $perubahan, $keterangan ?: 'Pembaruan stok manual']);
        $pdo->commit();

        set_flash('success', 'Stok "' . $prod['nama_produk'] . '" diperbarui menjadi ' . $newStok . ' unit.');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        set_flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Gagal memperbarui stok.');
    }

    header('Location: ../admin/stok.php');
    exit;
}

header('Location: ../admin/produk.php');
exit;
