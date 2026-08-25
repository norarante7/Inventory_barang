<?php
include "config/database.php";

$totalBarang = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM barang")
);

$totalKategori = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori")
);

$totalStok = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(stok) as total FROM barang")
);

$totalNilai = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(stok * harga) as total FROM barang")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Inventory</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <h1>Dashboard Inventory</h1>

    <div class="dashboard-grid">

        <div class="stat-card">
            <h3>Total Barang</h3>
            <p><?= $totalBarang['total']; ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Kategori</h3>
            <p><?= $totalKategori['total']; ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Stok</h3>
            <p><?= $totalStok['total']; ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Nilai Barang</h3>
            <p>Rp <?= number_format($totalNilai['total'],0,",","."); ?></p>
        </div>

    </div>

    <div class="card">

        <h2>Menu Utama</h2>

        <div class="menu-center">

            <a href="barang/index.php" class="btn">
                Data Barang
            </a>

            <a href="kategori/index.php" class="btn">
                Data Kategori
            </a>

        </div>

    </div>

</div>

<footer class="footer">
    <h3>Inventory Management System</h3>
    <p>CRUD Barang & Kategori dengan PHP Native dan MySQL</p>
    <small>© 2026 - Novianti Nora</small>
</footer>

</body>
</html>