<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/header.php';
?>

<section class="content">
    <h2>Tentang Aplikasi</h2>
    <p>Halaman ini menjelaskan tujuan aplikasi.</p>

    <h3>Pengujian Helper Library</h3>

    <?php
    $email = "mahasiswa@gmail.com";

    if (validasiEmail($email)) {
        echo "<p>Email $email valid.</p>";
    } else {
        echo "<p>Email $email tidak valid.</p>";
    }
    ?>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>