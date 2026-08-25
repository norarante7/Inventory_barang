<?php
include "../config/database.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_kategori'];

    mysqli_query(
        $conn,
        "INSERT INTO kategori(nama_kategori)
         VALUES('$nama')"
    );

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

    <h1>Tambah Kategori</h1>

    <div class="card form-card">

        <form method="POST">

            <div class="form-group">

                <label>Nama Kategori</label>

                <input
                    type="text"
                    name="nama_kategori"
                    required
                >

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