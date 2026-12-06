<?php
if (!defined('BASE_URL')) {
    http_response_code(403);
    exit('Akses langsung ditolak.');
}
?>
    </div>
</main>

<footer class="site-footer no-print">
    <div class="container footer-grid">
        <div>
            <strong>Sistem Informasi E-Business Koperasi Sekolah</strong><br>
            <span><?= e(APP_SCHOOL_NAME) ?> • Jam Operasional: 08.00 s/d Sekolah Tutup</span><br>
            <small>Sistem ini adalah prototipe pembelajaran mata kuliah E-Business System (pembayaran & transaksi bersifat simulasi).</small>
        </div>
        <div class="footer-links">
            <a href="<?= BASE_URL ?>/produk.php">Katalog</a>
            <a href="<?= BASE_URL ?>/kebijakan-privasi.php">Kebijakan Privasi</a>
            <a href="<?= BASE_URL ?>/syarat-ketentuan.php">Ketentuan Penggunaan</a>
        </div>
    </div>
</footer>

<script src="<?= BASE_URL ?>/js/script.js"></script>
</body>
</html>
