<?php
require_once __DIR__ . '/../../config/database.php';

if (isset($_POST['submit'])) {

    $nama       = $_POST['nama'];
    $kategori   = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok       = $_POST['stok'];
    $gambar     = $_POST['gambar'];

    $sql = "INSERT INTO data_barang 
            (nama, kategori, harga_jual, harga_beli, stok, gambar)
            VALUES 
            ('$nama', '$kategori', '$harga_jual', '$harga_beli', '$stok', '$gambar')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: index.php?page=user/list");
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>

<section class="content">
    <h2>Tambah Barang</h2>

    <form method="POST">

        <label>Nama Barang</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Kategori</label><br>
        <input type="text" name="kategori" required><br><br>

        <label>Harga Jual</label><br>
        <input type="number" name="harga_jual" required><br><br>

        <label>Harga Beli</label><br>
        <input type="number" name="harga_beli" required><br><br>

        <label>Stok</label><br>
        <input type="number" name="stok" required><br><br>

        <label>Nama File Gambar</label><br>
        <input type="text" name="gambar" placeholder="contoh: laptop.jpg"><br><br>

        <button type="submit" name="submit">Tambah Barang</button>

        <a href="index.php?page=user/list">Kembali</a>

    </form>
</section>