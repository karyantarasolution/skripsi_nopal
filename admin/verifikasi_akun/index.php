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
            <h3 style="color: var(--gold); font-weight: 700;">Verifikasi Akun Pengguna</h3>
            <p style="color: var(--text-dim); font-size: 0.9rem;">Kelola persetujuan akses login bagi anggota baru.</p>
        </div>
        <div class="glass" style="padding: 10px 20px; font-size: 0.8rem; color: var(--text-dim);">
            <i class="fas fa-info-circle" style="color: var(--gold); margin-right: 5px;"></i> Klik Setuju untuk aktivasi instan
        </div>
    </div>

    <div class="glass" style="padding: 30px;">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE peran='anggota' ORDER BY CASE WHEN status_akun = 'Pending' THEN 1 ELSE 2 END, id_pengguna DESC");
                    
                    if(mysqli_num_rows($sql) > 0){
                        while($data = mysqli_fetch_array($sql)){
                    ?>
                    <tr>
                        <td align="center"><?php echo $no++; ?></td>
                        <td><strong><?php echo $data['nama_lengkap']; ?></strong></td>
                        <td style="color: var(--text-dim);"><?php echo $data['username']; ?></td>
                        <td align="center">
                            <?php if($data['status_akun'] == 'Pending') { ?>
                                <span style="background: rgba(243, 156, 18, 0.1); color: #f39c12; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; border: 1px solid #f39c12;">Menunggu</span>
                            <?php } elseif($data['status_akun'] == 'Aktif') { ?>
                                <span style="background: rgba(46, 204, 113, 0.1); color: #2ecc71; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; border: 1px solid #2ecc71;">Aktif</span>
                            <?php } else { ?>
                                <span style="background: rgba(231, 76, 60, 0.1); color: #e74c3c; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; border: 1px solid #e74c3c;">Ditolak</span>
                            <?php } ?>
                        </td>
                        <td align="center">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <?php if($data['status_akun'] == 'Pending') { ?>
                                    <a href="proses.php?id=<?php echo $data['id_pengguna']; ?>&aksi=Aktif" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.7rem;" onclick="return confirm('Aktifkan akun ini?')">
                                        <i class="fas fa-check"></i> Setuju
                                    </a>
                                    <a href="proses.php?id=<?php echo $data['id_pengguna']; ?>&aksi=Ditolak" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.7rem; color: #ff6464; border-color: #ff6464;" onclick="return confirm('Tolak akun ini?')">
                                        <i class="fas fa-ban"></i> Tolak
                                    </a>
                                <?php } else { ?>
                                    <a href="proses.php?id=<?php echo $data['id_pengguna']; ?>&aksi=Pending" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.7rem; border-color: var(--secondary); color: var(--secondary);" onclick="return confirm('Reset jadi Pending?')">
                                        <i class="fas fa-undo"></i> Reset
                                    </a>
                                <?php } ?>
                                <a href="hapus.php?id=<?php echo $data['id_pengguna']; ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.7rem; border-color: #ff6464; color: #ff6464; opacity: 0.6;" onclick="return confirm('Hapus Permanen?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' align='center'>Belum ada data pengguna.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>