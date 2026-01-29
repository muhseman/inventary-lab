<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

// TAMBAH DATA
if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lokasi = $_POST['lokasi'];

    mysqli_query($conn, "
        INSERT INTO inventaris (nama_barang, jumlah, kondisi, lokasi)
        VALUES ('$nama', '$jumlah', '$kondisi', '$lokasi')
    ");
}

// AMBIL DATA
$data = mysqli_query($conn, "SELECT * FROM inventaris ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Inventaris | Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f4f6f9;
}

.page-title {
    font-weight: 600;
    color: #0d47a1;
}

.card {
    border: none;
    border-radius: 14px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}

.card-header {
    background-color: #0d47a1;
    color: white;
    font-weight: 600;
    border-radius: 14px 14px 0 0;
}

.table th {
    background-color: #e3f2fd;
    color: #0d47a1;
}
</style>
</head>

<body>

<div class="container-fluid px-4 py-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold text-primary">Inventaris Laboratorium</h3>
        <small class="text-muted">Manajemen data barang inventaris</small>
    </div>

    <!-- FORM (COMPACT) -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Kondisi</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="">Pilih</option>
                        <option value="Baik">Baik</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <button name="simpan" class="btn btn-primary w-100">
                        + Tambah
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="card">
        <div class="card-header bg-primary text-white fw-semibold">
            Data Inventaris
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Barang</th>
                        <th width="10%">Jumlah</th>
                        <th width="15%">Kondisi</th>
                        <th width="20%">Lokasi</th>
                    </tr>
                </thead>

                <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nama_barang']; ?></td>
                        <td><?= $row['jumlah']; ?></td>
                        <td><?= $row['kondisi']; ?></td>
                        <td><?= $row['lokasi']; ?></td>
                    </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($data)==0) { ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada data inventaris
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>

</html>
