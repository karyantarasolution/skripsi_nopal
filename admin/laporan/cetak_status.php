<?php
include '../../config/koneksi.php';
session_start();
if($_SESSION['role'] != "admin") exit;

$status = $_GET['status'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Anggota - <?php echo $status; ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background-color: #eee; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>GAPENSI KOTA BANJARMASIN</h2>
        <h3>LAPORAN ANGGOTA BERDASARKAN STATUS: <?php echo strtoupper($status); ?></h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Perusahaan</th>
                <th>Pemilik</th>
                <th>Alamat</th>
                <th>Bidang Usaha</th>
                <th>Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $sql = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE status='$status' ORDER BY nama_perusahaan ASC");
            if(mysqli_num_rows($sql) > 0) {
                while($data = mysqli_fetch_array($sql)){
            ?>
            <tr>
                <td align="center"><?php echo $no++; ?></td>
                <td><?php echo $data['nama_perusahaan']; ?></td>
                <td><?php echo $data['nama_pemilik']; ?></td>
                <td><?php echo $data['alamat']; ?></td>
                <td><?php echo $data['bidang_usaha']; ?></td>
                <td align="center"><?php echo date('d/m/Y', strtotime($data['tanggal_daftar'])); ?></td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='6' align='center'>Tidak ada data dengan status ini.</td></tr>";
            } 
            ?>
        </tbody>
    </table>
    <div style="text-align: right; margin-top: 40px;">
        <p>Banjarmasin, <?php echo date('d F Y'); ?></p>
        <br><br>
        <p>( Administrator )</p>
    </div>
</body>
</html>