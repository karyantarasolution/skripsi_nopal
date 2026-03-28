<?php
include '../../config/koneksi.php';
session_start();

if($_SESSION['role'] != "admin"){
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM pendaftaran WHERE id_daftar='$id'");

if($query){
    echo "<script>alert('Data Anggota Terhapus'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal Hapus'); window.location='index.php';</script>";
}
?>