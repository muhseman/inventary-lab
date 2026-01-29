<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data = mysqli_fetch_assoc($q);

if ($data && password_verify($password, $data['password'])) {

    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    header("Location: ../index.php");
    exit;

} else {
    header("Location: login.php?error=Username atau password salah");
    exit;
}
