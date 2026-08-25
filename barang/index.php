<?php

include "../config/database.php";

$keyword = '';

if(isset($_GET['cari'])){
    $keyword = $_GET['cari'];
}

$sql = "
SELECT
    barang.*,
    kategori.nama_kategori
FROM barang
JOIN kategori
ON barang.id_kategori = kategori.id_kategori
WHERE barang.nama_barang LIKE '%$keyword%'
ORDER BY barang.id DESC
";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Barang</title>

    <link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container">

    <h1>Data Barang</h1>

    <div class="button-center">

        <a href="../index.php" class="btn">
            Dashboard
        </a>

        <a href="create.php" class="btn btn-success">
            Tambah Barang
        </a>

    </div>

    <form method="GET" class="search-box">

    <input
        type="text"
        name="cari"
        placeholder="Cari nama barang..."
        value="<?= $keyword ?>"
    >

    <button type="submit" class="btn">
        Cari
    </button>

    <a href="index.php" class="btn btn-reset">
        Reset
    </a>

</form>

    <div class="card">

        <table>

            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>

            <?php if(mysqli_num_rows($result) > 0){ ?>

                <?php while($row = mysqli_fetch_assoc($result)){ ?>

                <tr>

                    <td><?= $row['id']; ?></td>

                    <td><?= $row['nama_barang']; ?></td>

                    <td><?= $row['stok']; ?></td>

                    <td>
                        Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                    </td>

                    <td><?= $row['nama_kategori']; ?></td>

                    <td>

                        <a
                            href="edit.php?id=<?= $row['id']; ?>"
                            class="btn">
                            Edit
                        </a>

                        <a
                            href="delete.php?id=<?= $row['id']; ?>"
                            class="btn btn-delete"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </a>

                    </td>

                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="6" style="text-align:center;">
                        Data tidak ditemukan
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</div>

<footer class="footer">
    <h3>Inventory Management System</h3>
    <p>CRUD Barang & Kategori dengan PHP Native dan MySQL</p>
    <small>© 2026 - Novianti Nora</small>
</footer>

</body>
</html>