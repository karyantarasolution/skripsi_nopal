<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "nopal_pkl";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Definisikan BASE_URL secara dinamis untuk memudahkan pemindahan antar laptop
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$base_url = $protocol . "://" . $host . "/nopal_pkl/"; // Ganti nopal_pkl jika nama folder diubah
?>