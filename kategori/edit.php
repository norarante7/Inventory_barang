<?php
include "../config/database.php";

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM kategori
     WHERE id_kategori='$id'"
);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama_kategori'];

    mysqli_query(
        $conn,
        "UPDATE kategori
         SET nama_kategori='$nama'
         WHERE id_kategori='$id'"
    );

    header("Location:index.php");
}
?>

<h2>Edit Kategori</h2>

<form method="POST">

    Nama Kategori :

    <input
        type="text"
        name="nama_kategori"
        value="<?= $row['nama_kategori']; ?>"
    >

    <button type="submit" name="update">
        Update
    </button>

</form>