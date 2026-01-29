<?php
session_start();
include "../config/koneksi.php";

// Validasi akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../auth/login.php");
    exit;
}

// Proses pengembalian
if (isset($_GET['kembali'])) {
    $id = $_GET['kembali'];

    // Ambil data peminjaman
    $q = mysqli_query($conn,"
        SELECT * FROM peminjaman 
        WHERE id='$id' AND status='Dipinjam'
    ");
    $data = mysqli_fetch_assoc($q);

    if ($data) {
        // Update status peminjaman
        mysqli_query($conn,"
            UPDATE peminjaman 
            SET status='Dikembalikan',
                tanggal_kembali=CURDATE()
            WHERE id='$id'
        ");

        // Tambah stok inventaris
        mysqli_query($conn,"
            UPDATE inventaris 
            SET jumlah = jumlah + {$data['jumlah']}
            WHERE id = {$data['inventaris_id']}
        ");
    }

    header("Location: pengembalian.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengembalian Barang</title>
</head>
<body>

<h2>Pengembalian Alat / Bahan</h2>

<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Jumlah</th>
    <th>Tanggal Pinjam</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$q = mysqli_query($conn,"
    SELECT peminjaman.*, inventaris.nama_barang
    FROM peminjaman
    JOIN inventaris ON peminjaman.inventaris_id = inventaris.id
    WHERE peminjaman.status='Dipinjam'
");

while ($d = mysqli_fetch_assoc($q)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_barang'] ?></td>
    <td><?= $d['jumlah'] ?></td>
    <td><?= $d['tanggal_pinjam'] ?></td>
    <td>
        <a href="?kembali=<?= $d['id'] ?>" 
           onclick="return confirm('Konfirmasi pengembalian?')">
           Kembalikan
        </a>
    </td>
</tr>
<?php } ?>
</table>

<br>
<a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
