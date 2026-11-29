<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/header.php';
?>

<section class="content">
    <h2>Halaman Home</h2>
    <p>Ini adalah konten khusus halaman beranda.</p>

    <h3>Pengujian Helper Library</h3>

    <p>Harga: <?= formatRupiah(150000); ?></p>

    <p>Diskon 10%:
        <?= formatRupiah(hitungDiskon(150000, 10)); ?>
    </p>

    <p>Ringkas teks:
        <?= ringkasTeks("PHP modular membuat program lebih terstruktur dan mudah dikembangkan.", 30); ?>
    </p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>