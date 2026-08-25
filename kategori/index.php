<?php

include "../config/database.php";

$keyword = '';

if(isset($_GET['cari'])){
    $keyword = $_GET['cari'];
}

$sql = "
SELECT *
FROM kategori
WHERE nama_kategori LIKE '%$keyword%'
ORDER BY id_kategori ASC
";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Kategori</title>

    <link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container">

    <h1>Data Kategori</h1>

    <div class="button-center">

        <a href="../index.php" class="btn">
            Dashboard
        </a>

        <a href="create.php" class="btn btn-success">
            Tambah Kategori
        </a>

    </div>

    <form method="GET" class="search-box">

    <input
        type="text"
        name="cari"
        placeholder="Cari kategori..."
        value="<?= $keyword ?>"
    >

    <button type="submit" class="btn">
        Cari
    </button>

    <a href="index.php" class="btn btn-reset">
        Reset
    </a>

</form>

    </form>

    <div class="card">

        <table>

            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

            <tr>

                <td><?= $row['id_kategori']; ?></td>

                <td><?= $row['nama_kategori']; ?></td>

                <td>

                    <a
                        href="edit.php?id=<?= $row['id_kategori']; ?>"
                        class="btn">
                        Edit
                    </a>

                    <a
                        href="delete.php?id=<?= $row['id_kategori']; ?>"
                        class="btn btn-delete"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                        Hapus
                    </a>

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