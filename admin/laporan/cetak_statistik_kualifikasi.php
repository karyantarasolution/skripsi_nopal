<?php
include '../../config/koneksi.php';
session_start();
if($_SESSION['role'] != "admin") exit;

// Hitung Statistik
$kecil = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE kualifikasi='Kecil' AND status='Aktif'"));
$menengah = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE kualifikasi='Menengah' AND status='Aktif'"));
$besar = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE kualifikasi='Besar' AND status='Aktif'"));
$total = $kecil + $menengah + $besar;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Statistik Kualifikasi</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; font-size: 13px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 20px; text-transform: uppercase; }
        .header p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 12px; }
        th { background-color: #f2f2f2; text-transform: uppercase; }
        .footer { margin-top: 50px; text-align: right; }
        .summary-box { margin-bottom: 20px; padding: 15px; border: 1px solid #000; display: inline-block; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>GAPENSI KOTA BANJARMASIN</h2>
        <p>Alamat: Jl. Adyaksa No. 01, Banjarmasin, Kalimantan Selatan</p>
        <hr>
        <h3>LAPORAN STATISTIK KUALIFIKASI ANGGOTA AKTIF</h3>
    </div>

    <div class="summary-box">
        <strong>Ringkasan Data:</strong><br>
        Total Anggota Terdaftar (Aktif): <?php echo $total; ?> Perusahaan
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tingkat Kualifikasi</th>
                <th>Jumlah Anggota</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">1</td>
                <td>KECIL (K)</td>
                <td align="center"><?php echo $kecil; ?></td>
                <td align="center"><?php echo ($total > 0) ? round(($kecil/$total)*100, 2) : 0; ?>%</td>
            </tr>
            <tr>
                <td align="center">2</td>
                <td>MENENGAH (M)</td>
                <td align="center"><?php echo $menengah; ?></td>
                <td align="center"><?php echo ($total > 0) ? round(($menengah/$total)*100, 2) : 0; ?>%</td>
            </tr>
            <tr>
                <td align="center">3</td>
                <td>BESAR (B)</td>
                <td align="center"><?php echo $besar; ?></td>
                <td align="center"><?php echo ($total > 0) ? round(($besar/$total)*100, 2) : 0; ?>%</td>
            </tr>
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background: #eee;">
                <td colspan="2" align="right">TOTAL</td>
                <td align="center"><?php echo $total; ?></td>
                <td align="center">100%</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 30px;">
        <p><em>Catatan: Data ini diambil berdasarkan status anggota yang sudah diaktifkan/diverifikasi oleh sistem.</em></p>
    </div>

    <div class="footer">
        <p>Dicetak pada: <?php echo date('d F Y H:i'); ?></p>
        <p>Banjarmasin, <?php echo date('d F Y'); ?></p>
        <br><br><br>
        <p><strong>( Administrator Gapensi )</strong></p>
    </div>
</body>
</html>
