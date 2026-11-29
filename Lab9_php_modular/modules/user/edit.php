<?php
require_once __DIR__ . '/../../config/database.php';

$id = $_GET['id'] ?? '';

$query = mysqli_query($conn, "SELECT * FROM data_barang WHERE id_barang='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<p>Data barang tidak ditemukan.</p>";
    exit;
}

if (isset($_POST['submit'])) {

    $nama       = $_POST['nama'];
    $kategori   = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok       = $_POST['stok'];
    $gambar     = $_POST['gambar'];

    $sql = "UPDATE data_barang SET
            nama='$nama',
            kategori='$kategori',
            harga_jual='$harga_jual',
            harga_beli='$harga_beli',
            stok='$stok',
            gambar='$gambar'
            WHERE id_barang='$id'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: index.php?page=user/list");
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>

<section class="content">
    <h2>Edit Barang</h2>

    <form method="POST">

        <label>Nama Barang</label><br>
        <input type="text" name="nama"
               value="<?= htmlspecialchars($data['nama']); ?>" required><br><br>

        <label>Kategori</label><br>
        <input type="text" name="kategori"
               value="<?= htmlspecialchars($data['kategori']); ?>" required><br><br>

        <label>Harga Jual</label><br>
        <input type="number" name="harga_jual"
               value="<?= $data['harga_jual']; ?>" required><br><br>

        <label>Harga Beli</label><br>
        <input type="number" name="harga_beli"
               value="<?= $data['harga_beli']; ?>" required><br><br>

        <label>Stok</label><br>
        <input type="number" name="stok"
               value="<?= $data['stok']; ?>" required><br><br>

        <label>Nama File Gambar</label><br>
        <input type="text" name="gambar"
               value="<?= htmlspecialchars($data['gambar']); ?>"><br><br>

        <button type="submit" name="submit">Simpan Perubahan</button>

        <a href="index.php?page=user/list">Kembali</a>

    </form>
</section>