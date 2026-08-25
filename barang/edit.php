<?php
include "../config/database.php";

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM barang WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $id_kategori = $_POST['id_kategori'];

    $sql = "
    UPDATE barang
    SET
    nama_barang='$nama_barang',
    stok='$stok',
    harga='$harga',
    id_kategori='$id_kategori'
    WHERE id='$id'
    ";

    mysqli_query($conn,$sql);

    header("Location:index.php");
}

$kategori = mysqli_query($conn,
"SELECT * FROM kategori");
?>

<h2>Edit Barang</h2>

<form method="POST">

    Nama Barang :
    <input type="text"
           name="nama_barang"
           value="<?= $row['nama_barang']; ?>">
    <br><br>

    Stok :
    <input type="number"
           name="stok"
           value="<?= $row['stok']; ?>">
    <br><br>

    Harga :
    <input type="number"
           name="harga"
           value="<?= $row['harga']; ?>">
    <br><br>

    Kategori :

    <select name="id_kategori">

        <?php while($k = mysqli_fetch_assoc($kategori)){ ?>

        <option
        value="<?= $k['id_kategori']; ?>"
        <?= ($k['id_kategori']==$row['id_kategori']) ? 'selected' : ''; ?>>

        <?= $k['nama_kategori']; ?>

        </option>

        <?php } ?>

    </select>

    <br><br>

    <button type="submit" name="update">
        Update
    </button>

</form>