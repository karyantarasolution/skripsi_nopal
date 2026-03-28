<?php 
include '../../includes/header.php';
include '../../includes/navbar.php'; 
include '../../config/koneksi.php';

if($_SESSION['role'] != "admin"){
    header("Location: ../../index.php");
    exit;
}
?>

<div class="animate-fade">
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="color: var(--gold); font-weight: 700;">Verifikasi Data Usaha</h3>
            <p style="color: var(--text-dim); font-size: 0.9rem;">Tinjau rincian pendaftaran perusahaan anggota baru.</p>
        </div>
        <div class="glass" style="padding: 10px 20px; font-size: 0.8rem; color: var(--text-dim);">
            <i class="fas fa-building" style="color: var(--gold); margin-right: 5px;"></i> Menunggu Persetujuan
        </div>
    </div>

    <div class="glass" style="padding: 30px;">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Pemilik & Akun</th>
                        <th>Data Perusahaan</th>
                        <th>Klasifikasi</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = "SELECT pendaftaran.*, pengguna.nama_lengkap FROM pendaftaran JOIN pengguna ON pendaftaran.id_pengguna = pengguna.id_pengguna WHERE pendaftaran.status = 'Pending' ORDER BY pendaftaran.id_daftar DESC";
                    $sql = mysqli_query($koneksi, $query);
                    
                    if(mysqli_num_rows($sql) > 0){
                        while($data = mysqli_fetch_array($sql)){
                    ?>
                    <tr>
                        <td align="center"><?php echo $no++; ?></td>
                        <td>
                            <strong style="color: var(--white); font-size: 0.95rem;"><?php echo $data['nama_pemilik']; ?></strong><br>
                            <small style="color: var(--text-dim);">Akun: <?php echo $data['nama_lengkap']; ?></small>
                        </td>
                        <td>
                            <strong style="color: var(--gold);"><?php echo $data['nama_perusahaan']; ?></strong><br>
                            <span style="font-size: 0.8rem; color: var(--text-main);"><?php echo $data['alamat']; ?></span><br>
                            <small style="color: var(--text-dim);"><?php echo $data['email']; ?></small>
                        </td>
                        <td>
                            <div style="font-size: 0.85rem; color: var(--white);">
                                <i class="fas fa-tag"></i> <?php echo $data['bidang_usaha']; ?><br>
                                <i class="fas fa-level-up-alt"></i> <?php echo $data['kualifikasi']; ?>
                            </div>
                        </td>
                        <td align="center">
                            <span style="background: rgba(243, 156, 18, 0.1); color: #f39c12; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; border: 1px solid #f39c12;">PENDING</span>
                        </td>
                        <td align="center">
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <a href="proses_verifikasi.php?id=<?php echo $data['id_daftar']; ?>&aksi=Aktif" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.7rem; text-align: center;" onclick="return confirm('Setujui data usaha ini?')">
                                    <i class="fas fa-check"></i> Setujui
                                </a>
                                <a href="proses_verifikasi.php?id=<?php echo $data['id_daftar']; ?>&aksi=Ditolak" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.7rem; color: #ff6464; border-color: #ff6464;" onclick="return confirm('Tolak pendaftaran ini?')">
                                    <i class="fas fa-times"></i> Tolak
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='6' align='center' style='padding: 40px; color: var(--text-dim);'>
                            <i class='fas fa-check-circle' style='font-size: 2rem; display: block; margin-bottom: 10px; opacity: 0.3;'></i>
                            Semua data pendaftaran telah diproses.
                        </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>