<?php
include '../../config/koneksi.php';
session_start();
if($_SESSION['role'] != "admin") exit;

$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';
$where = ($tgl_awal && $tgl_akhir) ? "WHERE tanggal_bayar BETWEEN '$tgl_awal' AND '$tgl_akhir' AND status_verifikasi='Lunas'" : "WHERE status_verifikasi='Lunas'";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rekapitulasi Iuran Anggota</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 3px double #000; padding-bottom: 15px; }
        .header h2 { margin: 0; font-size: 20px; font-weight: 800; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 10px; }
        th { background-color: #f2f2f2; font-weight: bold; text-transform: uppercase; }
        .total-row { font-weight: bold; background: #eee; font-size: 13px; }
        .footer { margin-top: 40px; float: right; text-align: right; width: 250px; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>GAPENSI KOTA BANJARMASIN</h2>
        <p>Alamat: Jl. Adyaksa No. 01, Banjarmasin, Kalimantan Selatan</p>
        <hr>
        <h3>REKAPITULASI PENDAPATAN IURAN ANGGOTA</h3>
        <p>Periode: <?= ($tgl_awal && $tgl_akhir) ? date('d/m/Y', strtotime($tgl_awal)) . ' s/d ' . date('d/m/Y', strtotime($tgl_akhir)) : 'SEMUA DATA' ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Bayar</th>
                <th>Nama Perusahaan</th>
                <th>Keterangan Pembayaran</th>
                <th>Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_seluruh = 0;
            $sql = mysqli_query($koneksi, "SELECT pmb.*, pnd.nama_perusahaan 
                                           FROM pembayaran pmb 
                                           JOIN pendaftaran pnd ON pmb.id_daftar = pnd.id_daftar 
                                           $where ORDER BY pmb.tanggal_bayar ASC");
            if(mysqli_num_rows($sql) > 0){
                while($data = mysqli_fetch_array($sql)){
                    $total_seluruh += $data['jumlah'];
                    ?>
                    <tr>
                        <td align="center"><?php echo $no++; ?></td>
                        <td align="center"><?php echo date('d/m/Y', strtotime($data['tanggal_bayar'])); ?></td>
                        <td><?php echo $data['nama_perusahaan']; ?></td>
                        <td><?php echo $data['keterangan']; ?></td>
                        <td align="right"><?php echo number_format($data['jumlah'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='5' align='center'>Data Kosong</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" align="right">TOTAL PENDAPATAN</td>
                <td align="right">Rp <?php echo number_format($total_seluruh, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 30px;">
        <p><em>*Hanya menampilkan data pembayaran yang sudah berstatus "Lunas" (Telah Diverifikasi Admin).</em></p>
    </div>

    <div class="footer">
        <p>Banjarmasin, <?php echo date('d F Y'); ?></p>
        <br><br><br>
        <p><strong>( Bendahara Gapensi )</strong></p>
    </div>
</body>
</html>
