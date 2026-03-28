<?php
include '../../config/koneksi.php';
session_start();

if($_SESSION['role'] != "anggota"){
    echo "Akses Ditolak";
    exit;
}

$user = $_SESSION['username'];
$cek_user = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE username='$user'");
$data = mysqli_fetch_array($cek_user);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Kartu Anggota</title>
    <style>
        body { margin: 0; padding: 20px; font-family: 'Arial', sans-serif; -webkit-print-color-adjust: exact; }
        .kta-container {
            width: 85.6mm;
            height: 53.98mm;
            background: linear-gradient(135deg, #004d1a 0%, #00802b 100%);
            border-radius: 10px;
            position: relative;
            color: white;
            padding: 15px;
            box-sizing: border-box;
            overflow: hidden;
            border: 1px solid #000;
        }
        .header { display: flex; align-items: center; border-bottom: 2px solid rgba(255,255,255,0.5); padding-bottom: 10px; margin-bottom: 10px; }
        .logo { width: 40px; height: 40px; border-radius: 50%; background: #fff; padding: 2px; }
        .title { margin-left: 10px; }
        .title h1 { margin: 0; font-size: 14px; letter-spacing: 1px; }
        .title p { margin: 0; font-size: 6px; letter-spacing: 1px; }
        .content { display: flex; justify-content: space-between; font-size: 9px; }
        .label { font-size: 7px; color: #ccc; margin-bottom: 2px; }
        .value { font-size: 11px; font-weight: bold; margin-bottom: 8px; color: #f1c40f; text-transform: uppercase; }
        .value-sub { font-size: 10px; font-weight: bold; margin-bottom: 8px; }
        .qr-box { background: white; padding: 3px; border-radius: 4px; display: inline-block; }
        .validity { position: absolute; bottom: 10px; right: 15px; font-size: 7px; }
        
        @media print {
            @page { size: auto; margin: 0mm; }
            body { padding: 20px; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="kta-container">
        <div style="position: absolute; top: -30px; right: -30px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -30px; left: -30px; width: 80px; height: 80px; background: rgba(241, 196, 15, 0.2); border-radius: 50%;"></div>

        <div class="header">
            <img src="../../assets/img/logo.jpeg" class="logo">
            <div class="title">
                <h1>GAPENSI</h1>
                <p>GABUNGAN PELAKSANA KONSTRUKSI NASIONAL INDONESIA</p>
                <p style="margin-top: 2px; font-weight: bold; color: #f1c40f;">KARTU TANDA ANGGOTA</p>
            </div>
        </div>

        <div class="content">
            <div style="flex: 2;">
                <div class="label">NAMA PERUSAHAAN</div>
                <div class="value"><?php echo $data['nama_perusahaan']; ?></div>

                <div class="label">PENANGGUNG JAWAB</div>
                <div class="value-sub"><?php echo $data['nama_pemilik']; ?></div>

                <div class="label">NOMOR REGISTRASI</div>
                <div class="value-sub">#<?php echo str_pad($data['id_daftar'], 6, '0', STR_PAD_LEFT); ?></div>
            </div>
            <div style="flex: 1; text-align: right;">
                <div class="qr-box">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=50x50&data=<?php echo $data['id_daftar']; ?>" width="50">
                </div>
                <div style="margin-top: 5px; font-size: 8px; font-weight: bold; color: white;">
                    <?php echo $data['kualifikasi']; ?>
                </div>
            </div>
        </div>

        <div class="validity">
            BERLAKU S/D: 31 DES 2025
        </div>
    </div>

</body>
</html>