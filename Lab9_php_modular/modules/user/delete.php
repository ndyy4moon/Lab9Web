<?php
require_once __DIR__ . '/../../config/database.php';

$id = $_GET['id'] ?? '';

if (isset($_POST['hapus'])) {

    $sql = "DELETE FROM data_barang WHERE id_barang='$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: index.php?page=user/list");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
}

$query = mysqli_query($conn, "SELECT * FROM data_barang WHERE id_barang='$id'");
$data = mysqli_fetch_assoc($query);
?>

<section class="content">
    <h2>Hapus Barang</h2>

    <?php if ($data): ?>

        <p>Apakah kamu yakin ingin menghapus barang ini?</p>

        <p>
            <strong><?= htmlspecialchars($data['nama']); ?></strong>
        </p>

        <form method="POST">
            <button type="submit" name="hapus">Ya, Hapus</button>
            <a href="index.php?page=user/list">Batal</a>
        </form>

    <?php else: ?>

        <p>Data barang tidak ditemukan.</p>
        <a href="index.php?page=user/list">Kembali</a>

    <?php endif; ?>
</section>