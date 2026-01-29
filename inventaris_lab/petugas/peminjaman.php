<?php
include "../config/koneksi.php";

if (isset($_POST['pinjam'])) {
  mysqli_query($conn,"INSERT INTO peminjaman VALUES(
    NULL,
    '$_POST[id_barang]',
    '$_POST[jumlah]',
    CURDATE(),
    NULL,
    'Dipinjam'
  )");
}
?>
