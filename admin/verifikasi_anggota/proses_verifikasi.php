<?php
include '../../config/koneksi.php';
session_start();

if($_SESSION['role'] != "admin"){
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'];
$aksi = $_GET['aksi']; // Aktif atau Ditolak

$query = mysqli_query($koneksi, "UPDATE pendaftaran SET status='$aksi' WHERE id_daftar='$id'");

if($query){
    echo "<script>alert('Status Usaha Berhasil Diupdate!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal update.'); window.location='index.php';</script>";
}
?>