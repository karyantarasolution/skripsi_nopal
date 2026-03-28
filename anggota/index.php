<?php 
session_start();
if(!isset($_SESSION['status']) || $_SESSION['role'] != "anggota"){
    header("Location: ../login.php");
    exit;
}
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/navbar.php'; 

$id_user = $_SESSION['id_pengguna'];

// Status Akun
$sql_akun = mysqli_query($koneksi, "SELECT status_akun FROM pengguna WHERE id_pengguna='$id_user'");
$data_akun = mysqli_fetch_array($sql_akun);
$status_akun = $data_akun['status_akun'];

// Status Usaha
$sql_usaha = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE id_pengguna='$id_user'");
$data_usaha = mysqli_fetch_array($sql_usaha);
$cek_usaha = mysqli_num_rows($sql_usaha);

if($cek_usaha > 0){
    $status_usaha = $data_usaha['status'];
} else {
    $status_usaha = "Belum Ada";
}
?>

<div class="animate-fade">
    <div style="margin-bottom: 30px;">
        <h3 style="color: var(--gold); font-weight: 700;">Halo, <?= $_SESSION['nama'] ?>!</h3>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Selamat datang di portal anggota Gapensi PKL.</p>
    </div>

    <?php if($status_akun == 'Pending' || $status_usaha == 'Pending'): ?>
        <div class="alert alert-error glass" style="border-left: 5px solid var(--gold); padding: 30px; margin-bottom: 40px;">
            <div style="font-size: 1.5rem; color: var(--gold); margin-bottom: 10px;">
                <i class="fas fa-hourglass-half"></i> Menunggu Verifikasi Admin
            </div>
            <p style="color: var(--text-main); font-size: 0.95rem; line-height: 1.6;">
                Pendaftaran akun dan usaha Anda sedang dalam tahap peninjauan oleh tim administrator. 
                Mohon tunggu proses verifikasi selesai untuk mengakses fitur lengkap seperti pembayaran iuran dan cetak kartu anggota.
            </p>
        </div>
    <?php else: ?>
        <div class="alert alert-success glass" style="border-left: 5px solid var(--secondary); margin-bottom: 40px;">
            <i class="fas fa-check-circle"></i> Akun Anda sudah AKTIF. Semua fitur telah terbuka!
        </div>
    <?php endif; ?>

    <div class="stats-grid">
        <!-- Card 1: Profil Usaha -->
        <a href="data_usaha.php" style="text-decoration: none;">
            <div class="stat-card glass">
                <div class="stat-icon"><i class="fas fa-building"></i></div>
                <div class="stat-value" style="font-size: 1.2rem;"><?= ($cek_usaha > 0) ? $data_usaha['nama_perusahaan'] : 'Belum Ada Data' ?></div>
                <div class="stat-label">Profil Perusahaan</div>
                <div style="margin-top: 15px; font-size: 0.75rem; color: <?= ($status_usaha == 'Aktif') ? 'var(--secondary)' : 'var(--gold)' ?>;">
                    <i class="fas fa-circle" style="font-size: 0.6rem;"></i> Status: <?= $status_usaha ?>
                </div>
            </div>
        </a>

        <!-- Card 2: Iuran -->
        <?php if($status_usaha == 'Aktif'): ?>
            <a href="iuran/index.php" style="text-decoration: none;">
                <div class="stat-card glass">
                    <div class="stat-icon" style="color: var(--secondary); background: rgba(100, 255, 218, 0.1);"><i class="fas fa-wallet"></i></div>
                    <div class="stat-value" style="font-size: 1.2rem;">Manajemen Iuran</div>
                    <div class="stat-label">Pembayaran & Bukti</div>
                    <div style="margin-top: 15px; font-size: 0.75rem; color: var(--text-dim);">Klik untuk kelola iuran</div>
                </div>
            </a>
        <?php else: ?>
            <div class="stat-card glass" style="opacity: 0.5; filter: grayscale(1);">
                <div class="stat-icon" style="color: grey; background: rgba(128,128,128,0.1);"><i class="fas fa-lock"></i></div>
                <div class="stat-value" style="font-size: 1.2rem;">Iuran (Locked)</div>
                <div class="stat-label">Terbuka Setelah Aktif</div>
            </div>
        <?php endif; ?>

        <!-- Card 3: Kartu Anggota -->
        <?php if($status_usaha == 'Aktif'): ?>
            <a href="kartu_anggota/index.php" style="text-decoration: none;">
                <div class="stat-card glass">
                    <div class="stat-icon" style="color: #ffb142; background: rgba(255, 177, 66, 0.1);"><i class="fas fa-id-badge"></i></div>
                    <div class="stat-value" style="font-size: 1.2rem;">Kartu Digital</div>
                    <div class="stat-label">Cetak KTA Gapensi</div>
                    <div style="margin-top: 15px; font-size: 0.75rem; color: var(--text-dim);">Klik untuk download PDF</div>
                </div>
            </a>
        <?php else: ?>
            <div class="stat-card glass" style="opacity: 0.5; filter: grayscale(1);">
                <div class="stat-icon" style="color: grey; background: rgba(128,128,128,0.1);"><i class="fas fa-lock"></i></div>
                <div class="stat-value" style="font-size: 1.2rem;">KTA (Locked)</div>
                <div class="stat-label">Terbuka Setelah Aktif</div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Info Section -->
    <div class="glass" style="margin-top: 30px; padding: 40px; text-align: center;">
        <h4 style="color: var(--white); margin-bottom: 15px;">Butuh bantuan?</h4>
        <p style="color: var(--text-dim); margin-bottom: 25px;">Jika Anda memiliki kendala terkait pendaftaran atau verifikasi, silakan hubungi Sekretariat Gapensi.</p>
        <a href="https://wa.me/08xxxxxxxxx" class="btn btn-outline" style="border-radius: 30px;"><i class="fab fa-whatsapp"></i> Hubungi Admin</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>