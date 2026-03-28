<?php 
session_start();
if(!isset($_SESSION['status']) || $_SESSION['role'] != "admin"){
    header("Location: ../../login.php");
    exit;
}
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/navbar.php'; 
?>

<div class="animate-fade">
    <div style="margin-bottom: 30px;">
        <h3 style="color: var(--gold); font-weight: 700;">Pusat Laporan & Cetak</h3>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Kelola dan unduh laporan data Gapensi dalam format PDF profesional.</p>
    </div>

    <!-- Quick Master Reports -->
    <div class="glass" style="padding: 30px; margin-bottom: 30px;">
        <h4 style="color: var(--white); margin-bottom: 20px;"><i class="fas fa-file-export" style="color: var(--gold);"></i> Laporan Data Master (Tanpa Filter)</h4>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <a href="cetak_anggota.php" target="_blank" class="btn btn-primary" style="font-size: 0.8rem;">
                <i class="fas fa-users"></i> Seluruh Anggota
            </a>
            <a href="cetak_iuran.php" target="_blank" class="btn btn-outline" style="font-size: 0.8rem; border-color: var(--secondary); color: var(--secondary);">
                <i class="fas fa-history"></i> Riwayat Iuran
            </a>
            <a href="cetak_pendaftaran_baru.php" target="_blank" class="btn btn-outline" style="font-size: 0.8rem; border-color: #f1c40f; color: #f1c40f;">
                <i class="fas fa-calendar-plus"></i> Pendaftaran Bulan Ini
            </a>
            <a href="cetak_statistik_kualifikasi.php" target="_blank" class="btn btn-outline" style="font-size: 0.8rem; border-color: #e74c3c; color: #e74c3c;">
                <i class="fas fa-chart-pie"></i> Statistik Kualifikasi
            </a>
        </div>
    </div>

    <!-- Filtered Reports -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
        
        <!-- Filter 1: Bidang Usaha -->
        <div class="glass" style="padding: 30px;">
            <h4 style="color: var(--gold); margin-bottom: 20px;"><i class="fas fa-filter"></i> Berdasarkan Bidang</h4>
            <form action="cetak_filter_bidang.php" method="GET" target="_blank">
                <div class="form-group">
                    <label>Pilih Bidang Usaha:</label>
                    <select name="bidang" class="form-control" required>
                        <option value="">-- Pilih Bidang --</option>
                        <?php
                        $sql_bidang = mysqli_query($koneksi, "SELECT * FROM tb_bidang_usaha ORDER BY nama_bidang ASC");
                        while($row = mysqli_fetch_array($sql_bidang)){
                            echo "<option value='".$row['nama_bidang']."'>".$row['nama_bidang']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fas fa-print"></i> Cetak Laporan</button>
            </form>
        </div>

        <!-- Filter 2: Rekap Iuran Periode -->
        <div class="glass" style="padding: 30px;">
            <h4 style="color: var(--gold); margin-bottom: 20px;"><i class="fas fa-calendar-alt"></i> Rekap Iuran Periode</h4>
            <form action="cetak_rekap_iuran.php" method="GET" target="_blank">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Tgl Awal:</label>
                        <input type="date" name="tgl_awal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tgl Akhir:</label>
                        <input type="date" name="tgl_akhir" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-outline" style="width: 100%; color: var(--secondary); border-color: var(--secondary);"><i class="fas fa-file-invoice-dollar"></i> Cetak Rekapitulasi</button>
            </form>
        </div>

        <!-- Filter 3: Status Anggota -->
        <div class="glass" style="padding: 30px;">
            <h4 style="color: var(--gold); margin-bottom: 20px;"><i class="fas fa-user-tag"></i> Berdasarkan Status</h4>
            <form action="cetak_status.php" method="GET" target="_blank">
                <div class="form-group">
                    <label>Pilih Status Anggota:</label>
                    <select name="status" class="form-control" required>
                        <option value="Aktif">Aktif (Terverifikasi)</option>
                        <option value="Pending">Pending (Belum Verifikasi)</option>
                        <option value="Non-Aktif">Non-Aktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-outline" style="width: 100%; color: #f39c12; border-color: #f39c12;"><i class="fas fa-print"></i> Cetak Status</button>
            </form>
        </div>

    </div>
</div>

<?php include '../../includes/footer.php'; ?>