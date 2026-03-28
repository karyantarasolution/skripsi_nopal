<?php
include '../../config/koneksi.php';
session_start();
if($_SESSION['role'] != "admin") exit;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Iuran</title>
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
        <h3>LAPORAN RIWAYAT PEMBAYARAN IURAN</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Perusahaan</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total = 0;
            $sql = mysqli_query($koneksi, "SELECT pembayaran.*, pendaftaran.nama_perusahaan FROM pembayaran JOIN pendaftaran ON pembayaran.id_daftar = pendaftaran.id_daftar ORDER BY tanggal_bayar DESC");
            while($data = mysqli_fetch_array($sql)){
                $total += $data['jumlah'];
            ?>
            <tr>
                <td align="center"><?php echo $no++; ?></td>
                <td align="center"><?php echo date('d/m/Y', strtotime($data['tanggal_bayar'])); ?></td>
                <td><?php echo $data['nama_perusahaan']; ?></td>
                <td><?php echo $data['keterangan']; ?></td>
                <td align="center"><?php echo $data['status_verifikasi']; ?></td>
                <td align="right"><?php echo number_format($data['jumlah'], 0, ',', '.'); ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td colspan="5" align="right" style="font-weight: bold;">TOTAL PEMASUKAN</td>
                <td align="right" style="font-weight: bold; background: #eee;"><?php echo number_format($total, 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>
    <div style="text-align: right; margin-top: 40px;">
        <p>Banjarmasin, <?php echo date('d F Y'); ?></p>
        <br><br>
        <p>( Bendahara / Admin )</p>
    </div>
</body>
</html>