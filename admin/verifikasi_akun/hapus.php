<?php
include '../../config/koneksi.php';
session_start();

if($_SESSION['role'] != "admin"){
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM pengguna WHERE id_pengguna='$id'");

if($query){
    echo "<script>alert('Akun Pengguna dan Seluruh Datanya Berhasil Dihapus Permanen.'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus akun.'); window.location='index.php';</script>";
}
?>