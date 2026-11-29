<?php
require_once __DIR__ . '/../../config/database.php';

$sql = "SELECT * FROM data_barang";
$result = mysqli_query($conn, $sql);
?>

<section class="content">
    <h2>Data Barang</h2>

    <a href="index.php?page=user/add">+ Tambah Barang</a>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <img
                            src="gambar/<?= htmlspecialchars($row['gambar']); ?>"
                            width="100"
                            alt="<?= htmlspecialchars($row['nama']); ?>"
                        >
                    </td>

                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['kategori']); ?></td>
                    <td><?= htmlspecialchars($row['harga_jual']); ?></td>
                    <td><?= htmlspecialchars($row['harga_beli']); ?></td>
                    <td><?= htmlspecialchars($row['stok']); ?></td>

                    <td>
                        <a href="index.php?page=user/edit&id=<?= $row['id_barang']; ?>">Edit</a> |
                        <a href="index.php?page=user/delete&id=<?= $row['id_barang']; ?>">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">Belum ada data barang.</td>
            </tr>

        <?php endif; ?>
    </table>
</section>