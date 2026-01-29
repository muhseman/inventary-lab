<?php
session_start();
if ($_SESSION['role'] != 'petugas') {
    header("Location: ../auth/login.php");
    exit;
}
echo "LOGIN PETUGAS BERHASIL";
