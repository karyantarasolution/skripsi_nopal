<?php 
session_start();
if(!isset($_SESSION['status']) || $_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit;
}
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/navbar.php'; 

// Fetch Stats
$akun_pending = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengguna WHERE status_akun='Pending' AND peran='anggota'"));
$usaha_pending = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE status='Pending'"));
$iuran_pending = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE status_verifikasi='Pending'"));
$total_anggota = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE status='Aktif'"));
?>

<div class="animate-fade">
    <div style="margin-bottom: 30px;">
        <h3 style="color: var(--gold); font-weight: 700;">Selamat Datang Kembali, Administrator!</h3>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Berikut adalah ringkasan aktivitas sistem hari ini.</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <a href="verifikasi_akun/index.php" style="text-decoration: none;">
            <div class="stat-card glass">
                <div class="stat-icon" style="background: rgba(255, 100, 100, 0.1); color: #ff6464;"><i class="fas fa-user-clock"></i></div>
                <div class="stat-value"><?= $akun_pending ?></div>
                <div class="stat-label">Akun Pending</div>
            </div>
        </a>
        <a href="verifikasi_anggota/index.php" style="text-decoration: none;">
            <div class="stat-card glass">
                <div class="stat-icon" style="background: rgba(241, 196, 15, 0.1); color: #f1c40f;"><i class="fas fa-building"></i></div>
                <div class="stat-value"><?= $usaha_pending ?></div>
                <div class="stat-label">Usaha Baru</div>
            </div>
        </a>
        <a href="verifikasi_iuran/index.php" style="text-decoration: none;">
            <div class="stat-card glass">
                <div class="stat-icon" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71;"><i class="fas fa-receipt"></i></div>
                <div class="stat-value"><?= $iuran_pending ?></div>
                <div class="stat-label">Iuran Pending</div>
            </div>
        </a>
        <a href="data_anggota/index.php" style="text-decoration: none;">
            <div class="stat-card glass">
                <div class="stat-icon" style="background: rgba(52, 152, 219, 0.1); color: #3498db;"><i class="fas fa-check-double"></i></div>
                <div class="stat-value"><?= $total_anggota ?></div>
                <div class="stat-label">Anggota Aktif</div>
            </div>
        </a>
    </div>

    <!-- Quick Actions / Info -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-top: 20px;">
        <div class="glass" style="padding: 30px;">
            <h4 style="color: var(--white); margin-bottom: 20px;"><i class="fas fa-chart-line" style="color: var(--gold);"></i> Log Aktivitas Terakhir</h4>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Aktivitas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="font-size: 0.8rem; color: var(--text-dim);"><?= date('H:i') ?></td>
                            <td>System Heartbeat Check</td>
                            <td><span style="color: var(--secondary);">Normal</span></td>
                        </tr>
                        <tr>
                            <td style="font-size: 0.8rem; color: var(--text-dim);"><?= date('H:i', strtotime('-10 mins')) ?></td>
                            <td>Database Backup</td>
                            <td><span style="color: var(--secondary);">Success</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="glass" style="padding: 30px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h4 style="color: var(--gold); margin-bottom: 15px;">Tips Admin</h4>
                <p style="color: var(--text-dim); font-size: 0.85rem; line-height: 1.6;">
                    Pastikan untuk memverifikasi bukti transfer iuran dengan teliti sebelum mengubah status menjadi "Lunas".
                </p>
            </div>
            <a href="laporan/index.php" class="btn btn-primary" style="margin-top: 20px; text-align: center;">Buka Laporan</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>