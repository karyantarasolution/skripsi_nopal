<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query  = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username='$username' AND password='$password'");
$cek    = mysqli_num_rows($query);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($query);

    $_SESSION['id_pengguna'] = $data['id_pengguna'];
    $_SESSION['username'] = $username;
    $_SESSION['nama']     = $data['nama_lengkap'];
    $_SESSION['role']     = $data['peran'];
    $_SESSION['status']   = "login";

    if ($data['peran'] == "admin") {
        header("Location: admin/index.php");
    } else if ($data['peran'] == "anggota") {
        header("Location: anggota/index.php");
    } else {
        header("Location: index.php?pesan=gagal");
    }

} else {
    header("Location: index.php?pesan=gagal");
}
?>