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
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="color: var(--gold); font-weight: 700;">Kelola Data Anggota</h3>
            <p style="color: var(--text-dim); font-size: 0.9rem;">Daftar seluruh perusahaan yang terdaftar dalam sistem.</p>
        </div>
        <a href="../laporan/cetak_anggota.php" target="_blank" class="btn btn-outline" style="font-size: 0.8rem; border-color: var(--secondary); color: var(--secondary);">
            <i class="fas fa-print"></i> Cetak Semua
        </a>
    </div>

    <div class="glass" style="padding: 20px;">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Perusahaan</th>
                        <th>Pemilik</th>
                        <th>Bidang Usaha</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($koneksi, "SELECT * FROM pendaftaran ORDER BY id_daftar DESC");
                    while($data = mysqli_fetch_array($sql)){
                    ?>
                    <tr>
                        <td align="center"><?php echo $no++; ?></td>
                        <td><strong><?php echo $data['nama_perusahaan']; ?></strong></td>
                        <td><?php echo $data['nama_pemilik']; ?></td>
                        <td style="font-size: 0.8rem;"><?php echo $data['bidang_usaha']; ?></td>
                        <td style="font-size: 0.8rem;"><?php echo $data['no_hp']; ?></td>
                        <td align="center">
                            <?php if($data['status']=='Aktif'){ ?>
                                <span style="color: var(--secondary); font-weight: bold; font-size: 0.8rem;"><i class="fas fa-check-circle"></i> Aktif</span>
                            <?php } else { ?>
                                <span style="color: #ff6464; font-weight: bold; font-size: 0.8rem;"><i class="fas fa-clock"></i> <?php echo $data['status']; ?></span>
                            <?php } ?>
                        </td>
                        <td align="center">
                            <div style="display: flex; gap: 5px; justify-content: center;">
                                <a href="edit_anggota.php?id=<?php echo $data['id_daftar']; ?>" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.7rem; border-color: var(--gold); color: var(--gold);">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="hapus_anggota.php?id=<?php echo $data['id_daftar']; ?>" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.7rem; border-color: #ff6464; color: #ff6464;" onclick="return confirm('Hapus Permanen? Data tidak bisa kembali.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>