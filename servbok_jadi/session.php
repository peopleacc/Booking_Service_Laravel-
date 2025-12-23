<?php
session_start();
include 'koneksi.php'; // pastikan path sudah benar dan $conn sudah tersedia

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit();
}

$query1 = mysqli_query($conn, "SELECT * FROM customers WHERE email = '$_GET[email]'");
$data_cus = mysqli_fetch_array($query1);
$query2 = mysqli_query($conn, "SELECT * FROM pegawai WHERE email = '$_GET[email]'");
$data_adm = mysqli_fetch_array($query2);
?>