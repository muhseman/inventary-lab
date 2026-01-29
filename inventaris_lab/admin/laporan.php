<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

// QUERY LAPORAN
$total_barang = mysqli_fetch_row(
    mysqli_query($conn, "SELECT COUNT(*) FROM inventaris")
)[0];

$total_unit = mysqli_fetch_row(
    mysqli_query($conn, "SELECT SUM(jumlah) FROM inventaris")
)[0];

$kondisi = mysqli_query(
    $conn, "SELECT kondisi, COUNT(*) as total FROM inventaris GROUP BY kondisi"
);

$lokasi = mysqli_query(
    $conn, "SELECT lokasi, COUNT(*) as total FROM inventaris GROUP BY lokasi"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Inventaris</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">

<h3 class="mb-4">Laporan Inventaris Laboratorium</h3>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h5>Total Jenis Barang</h5>
                <h2><?= $total_barang; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5>Total Unit Barang</h5>
                <h2><?= $total_unit ?? 0; ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">

<div class="col-md-6">
    <div class="card">
        <div class="card-header fw-bold">Berdasarkan Kondisi</div>
        <table class="table mb-0">
            <tr>
                <th>Kondisi</th>
                <th>Jumlah</th>
            </tr>
            <?php while ($k = mysqli_fetch_assoc($kondisi)) { ?>
            <tr>
                <td><?= $k['kondisi']; ?></td>
                <td><?= $k['total']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<div class="col-md-6">
    <div class="card">
        <div class="card-header fw-bold">Berdasarkan Lokasi</div>
        <table class="table mb-0">
            <tr>
                <th>Lokasi</th>
                <th>Jumlah</th>
            </tr>
            <?php while ($l = mysqli_fetch_assoc($lokasi)) { ?>
            <tr>
                <td><?= $l['lokasi']; ?></td>
                <td><?= $l['total']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

</div>

</div>
</body>
</html>
