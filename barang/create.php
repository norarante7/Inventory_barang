<?php

include "../config/database.php";

$kategori = mysqli_query(
    $conn,
    "SELECT * FROM kategori"
);

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $id_kategori = $_POST['id_kategori'];

    mysqli_query(
        $conn,
        "INSERT INTO barang
        (nama_barang,stok,harga,id_kategori)
        VALUES
        ('$nama','$stok','$harga','$id_kategori')"
    );

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

    <h1>Tambah Barang</h1>

    <div class="card form-card">

        <form method="POST">

            <div class="form-group">
                <label>Nama Barang</label>

                <input
                    type="text"
                    name="nama_barang"
                    required
                >
            </div>

            <div class="form-group">
                <label>Stok</label>

                <input
                    type="number"
                    name="stok"
                    required
                >
            </div>

            <div class="form-group">
                <label>Harga</label>

                <input
                    type="number"
                    name="harga"
                    required
                >
            </div>

            <div class="form-group">
                <label>Kategori</label>

                <select name="id_kategori">

                    <?php while($k=mysqli_fetch_assoc($kategori)){ ?>

                        <option value="<?= $k['id_kategori']; ?>">
                            <?= $k['nama_kategori']; ?>
                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="button-center">

                <a href="index.php" class="btn btn-delete">
                    Kembali
                </a>

                <button
                    type="submit"
                    name="simpan"
                    class="btn btn-success"
                >
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>