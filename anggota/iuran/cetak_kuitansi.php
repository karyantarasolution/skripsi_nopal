<?php
include '../../config/koneksi.php';
$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT pembayaran.*, pendaftaran.nama_perusahaan, pendaftaran.nama_pemilik 
                                 FROM pembayaran 
                                 JOIN pendaftaran ON pembayaran.id_daftar = pendaftaran.id_daftar 
                                 WHERE pembayaran.id_bayar='$id'");
$data = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kuitansi Pembayaran</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; padding: 40px; }
        .kuitansi { border: 2px solid #000; padding: 20px; width: 800px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 2px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .row { display: flex; margin-bottom: 10px; }
        .label { width: 200px; font-weight: bold; }
        .value { flex: 1; border-bottom: 1px dotted #000; }
        .amount { text-align: right; font-size: 24px; font-weight: bold; background: #eee; padding: 10px; margin-top: 20px; }
        .status { text-align: center; font-size: 20px; color: #555; border: 2px solid #555; padding: 5px; width: 150px; transform: rotate(-10deg); position: absolute; margin-left: 600px; }
    </style>
</head>
<body onload="window.print()">

    <div class="kuitansi">
        <div class="header">
            <h2>KUITANSI PEMBAYARAN</h2>
            <p>GAPENSI KOTA BANJARMASIN</p>
        </div>

        <div class="status">
            <?php echo strtoupper($data['status_verifikasi']); ?>
        </div>

        <div class="row">
            <div class="label">No. Transaksi</div>
            <div class="value">: #TRX-<?php echo str_pad($data['id_bayar'], 5, '0', STR_PAD_LEFT); ?></div>
        </div>
        <div class="row">
            <div class="label">Telah Terima Dari</div>
            <div class="value">: <?php echo $data['nama_perusahaan']; ?> (<?php echo $data['nama_pemilik']; ?>)</div>
        </div>
        <div class="row">
            <div class="label">Untuk Pembayaran</div>
            <div class="value">: <?php echo $data['keterangan']; ?></div>
        </div>
        <div class="row">
            <div class="label">Tanggal Bayar</div>
            <div class="value">: <?php echo date('d F Y', strtotime($data['tanggal_bayar'])); ?></div>
        </div>

        <div class="amount">
            Rp <?php echo number_format($data['jumlah'], 0, ',', '.'); ?>,-
        </div>

        <div style="margin-top: 40px; display: flex; justify-content: space-between;">
            <div style="text-align: center;">
                <br>
                Penyetor,
                <br><br><br><br>
                ( <?php echo $data['nama_pemilik']; ?> )
            </div>
            <div style="text-align: center;">
                Banjarmasin, <?php echo date('d F Y'); ?>
                <br>
                Bagian Keuangan,
                <br><br><br><br>
                ( Administrator )
            </div>
        </div>
    </div>

</body>
</html>