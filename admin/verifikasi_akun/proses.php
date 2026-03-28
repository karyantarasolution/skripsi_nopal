<?php
include '../../config/koneksi.php';
session_start();

if($_SESSION['role'] != "admin"){
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'];
$aksi = $_GET['aksi'];

$query = mysqli_query($koneksi, "UPDATE pengguna SET status_akun='$aksi' WHERE id_pengguna='$id'");

if($query){
    echo "<script>alert('Status Akun Berhasil Diupdate!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal update.'); window.location='index.php';</script>";
}
?>