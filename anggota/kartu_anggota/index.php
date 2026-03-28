<?php 
include '../../includes/header.php';
include '../../includes/navbar.php'; 
include '../../config/koneksi.php';

if($_SESSION['role'] != "anggota"){
    header("Location: ../../index.php");
    exit;
}

$id_user = $_SESSION['id_pengguna'];
$cek_validasi = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE id_pengguna='$id_user'");
$data = mysqli_fetch_array($cek_validasi);

if(!$data || $data['status'] != 'Aktif'){
    echo "<script>alert('Akses Ditolak! Data Usaha belum diverifikasi Admin.'); window.location='../index.php';</script>";
    exit;
}
?>

<div class="animate-fade">
    <div style="margin-bottom: 30px;">
        <h3 style="color: var(--gold); font-weight: 700;">Kartu Tanda Anggota (KTA) Digital</h3>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Tanda pengenal resmi keanggotaan Gapensi Anda.</p>
    </div>

    <div class="glass" style="padding: 40px; text-align: center;">
        <div class="alert alert-success glass" style="text-align: left; margin-bottom: 40px; border-left: 5px solid var(--secondary);">
            <i class="fas fa-certificate" style="color: var(--secondary);"></i>
            Status Anggota: <strong>AKTIF / TERVERIFIKASI</strong>. KTA ini sah digunakan untuk keperluan administrasi.
        </div>

        <div style="display: flex; justify-content: center; margin-bottom: 40px;">
            <!-- Premium Card UI -->
            <div style="
                width: 550px; 
                height: 320px; 
                background: linear-gradient(135deg, var(--primary-light) 0%, #001f3f 100%); 
                border-radius: 20px; 
                box-shadow: 0 20px 50px rgba(0,0,0,0.5); 
                color: white; 
                position: relative; 
                overflow: hidden;
                text-align: left;
                padding: 30px;
                border: 1px solid var(--glass-border);
            ">
                <!-- Decorative Elements -->
                <div style="position: absolute; top: -50px; right: -50px; width: 250px; height: 250px; background: radial-gradient(circle, var(--gold) 0%, transparent 70%); opacity: 0.1; border-radius: 50%;"></div>
                <div style="position: absolute; bottom: -50px; left: -50px; width: 200px; height: 200px; background: radial-gradient(circle, var(--secondary) 0%, transparent 70%); opacity: 0.05; border-radius: 50%;"></div>

                <!-- Header KTA -->
                <div style="display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; margin-bottom: 25px;">
                    <img src="../../assets/img/logo.jpeg" style="width: 50px; height: 50px; border-radius: 10px; border: 2px solid var(--gold); background: #fff; padding: 2px;">
                    <div style="margin-left: 20px;">
                        <h3 style="margin: 0; font-size: 20px; letter-spacing: 2px; font-weight: 800; color: var(--gold);">GAPENSI</h3>
                        <p style="margin: 0; font-size: 8px; letter-spacing: 2.2px; opacity: 0.7; font-weight: 500;">GABUNGAN PELAKSANA KONSTRUKSI NASIONAL INDONESIA</p>
                    </div>
                </div>

                <!-- Content KTA -->
                <div style="display: flex; justify-content: space-between;">
                    <div style="line-height: 1.6;">
                        <div style="font-size: 0.65rem; color: var(--gold); letter-spacing: 1px; font-weight: 600;">NAMA PERUSAHAAN</div>
                        <div style="font-size: 1.2rem; font-weight: 700; color: #fff; margin-bottom: 15px; text-shadow: 0 2px 4px rgba(0,0,0,0.3);"><?php echo strtoupper($data['nama_perusahaan']); ?></div>
                        
                        <div style="font-size: 0.65rem; color: var(--gold); letter-spacing: 1px; font-weight: 600;">PEMILIK / DIREKTUR</div>
                        <div style="font-size: 1rem; margin-bottom: 15px; font-weight: 500;"><?php echo $data['nama_pemilik']; ?></div>
                        
                        <div style="font-size: 0.65rem; color: var(--gold); letter-spacing: 1px; font-weight: 600;">NOMOR REGISTRASI</div>
                        <div style="font-family: monospace; font-size: 1.1rem; letter-spacing: 2px;"><?php echo str_pad($data['id_daftar'], 8, '0', STR_PAD_LEFT); ?></div>
                    </div>

                    <!-- QR and Badge -->
                    <div style="text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: flex-end;">
                        <div style="background: white; padding: 8px; border-radius: 12px; margin-bottom: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=85x85&data=<?php echo $data['id_daftar']; ?>" alt="QR Code">
                        </div>
                        <div style="background: var(--gold); color: var(--primary); padding: 4px 15px; border-radius: 30px; font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; box-shadow: 0 4px 10px rgba(212, 175, 55, 0.3);">
                            VERIFIED
                        </div>
                    </div>
                </div>

                <!-- Footer KTA -->
                <div style="position: absolute; bottom: 15px; right: 30px; font-size: 0.6rem; opacity: 0.5; color: var(--text-dim);">
                    Berlaku s/d: 31 Desember <?php echo date('Y'); ?>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="cetak_kartu.php?id=<?php echo $data['id_daftar']; ?>" target="_blank" class="btn btn-primary" style="padding: 14px 40px;">
                <i class="fas fa-print"></i> Cetak Kartu PDF
            </a>
            <a href="../index.php" class="btn btn-outline" style="padding: 14px 40px;">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>