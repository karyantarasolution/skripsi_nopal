<?php
include '../../config/koneksi.php';
session_start();

if($_SESSION['role'] != "admin"){
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'];
$status = $_GET['status'];

$query = mysqli_query($koneksi, "UPDATE pembayaran SET status_verifikasi='$status' WHERE id_bayar='$id'");

if($query){
    echo "<script>alert('Status Pembayaran Diupdate!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal Update'); window.location='index.php';</script>";
}
?>