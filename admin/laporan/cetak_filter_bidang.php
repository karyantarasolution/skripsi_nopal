<?php
include '../../config/koneksi.php';
session_start();
if($_SESSION['role'] != "admin") exit;

$bidang = isset($_GET['bidang']) ? mysqli_real_escape_string($koneksi, $_GET['bidang']) : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan per Bidang Usaha</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; font-size: 11px; line-height: 1.5; color: #333; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 3px double #000; padding-bottom: 15px; }
        .header h2 { margin: 0; font-size: 20px; font-weight: 800; }
        .header h3 { margin: 5px 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: #fff; }
        th, td { border: 1px solid #000; padding: 10px; }
        th { background-color: #f8f9fa; font-weight: bold; text-transform: uppercase; }
        .footer { margin-top: 40px; float: right; text-align: right; width: 250px; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>GAPENSI KOTA BANJARMASIN</h2>
        <p>Alamat: Jl. Adyaksa No. 01, Banjarmasin, Kalimantan Selatan</p>
        <hr>
        <h3>LAPORAN DATA ANGGOTA: <?= ($bidang) ? strtoupper($bidang) : 'SEMUA BIDANG' ?></h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Perusahaan</th>
                <th>Nama Pemilik</th>
                <th>Kualifikasi</th>
                <th>No. HP</th>
                <th>Email</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $where = ($bidang) ? "WHERE bidang_usaha='$bidang'" : "";
            $sql = mysqli_query($koneksi, "SELECT * FROM pendaftaran $where ORDER BY nama_perusahaan ASC");
            if(mysqli_num_rows($sql) > 0){
                while($data = mysqli_fetch_array($sql)){
                    ?>
                    <tr>
                        <td align="center"><?php echo $no++; ?></td>
                        <td><strong><?php echo $data['nama_perusahaan']; ?></strong></td>
                        <td><?php echo $data['nama_pemilik']; ?></td>
                        <td align="center"><?php echo $data['kualifikasi']; ?></td>
                        <td><?php echo $data['no_hp']; ?></td>
                        <td><?php echo $data['email']; ?></td>
                        <td style="font-size: 9px;"><?php echo $data['alamat']; ?></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='7' align='center'>Data Kosong</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Banjarmasin, <?php echo date('d F Y'); ?></p>
        <br><br><br>
        <p><strong>( Administrator Gapensi )</strong></p>
    </div>
</body>
</html>
