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
        <h3 style="color: var(--gold); font-weight: 700;">Verifikasi Pembayaran Iuran</h3>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Tinjau dan proses konfirmasi pembayaran iuran anggota.</p>
    </div>

    <div class="glass" style="padding: 20px;">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Perusahaan</th>
                        <th>Tgl Bayar</th>
                        <th>Jumlah</th>
                        <th>Ket</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($koneksi, "SELECT pembayaran.*, pendaftaran.nama_perusahaan 
                                                   FROM pembayaran 
                                                   JOIN pendaftaran ON pembayaran.id_daftar = pendaftaran.id_daftar 
                                                   ORDER BY field(status_verifikasi, 'Pending', 'Lunas', 'Ditolak') ASC, id_bayar DESC");
                    while($data = mysqli_fetch_array($sql)){
                    ?>
                    <tr>
                        <td align="center"><?php echo $no++; ?></td>
                        <td><strong><?php echo $data['nama_perusahaan']; ?></strong></td>
                        <td align="center"><?php echo date('d/m/Y', strtotime($data['tanggal_bayar'])); ?></td>
                        <td align="right" style="color: var(--gold); font-weight: 600;">Rp <?php echo number_format($data['jumlah'], 0, ',', '.'); ?></td>
                        <td style="font-size: 0.8rem;"><?php echo $data['keterangan']; ?></td>
                        <td align="center">
                            <a href="../../assets/img/bukti/<?php echo $data['bukti_transfer']; ?>" target="_blank" class="btn btn-outline" style="padding: 5px 12px; font-size: 0.7rem; border-color: var(--secondary); color: var(--secondary);">
                                <i class="fas fa-image"></i> Cek
                            </a>
                        </td>
                        <td align="center">
                            <?php if($data['status_verifikasi']=='Pending'){ ?>
                                <span style="background: rgba(243, 156, 18, 0.1); color: #f39c12; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; border: 1px solid #f39c12;">Pending</span>
                            <?php } elseif($data['status_verifikasi']=='Lunas'){ ?>
                                <span style="background: rgba(46, 204, 113, 0.1); color: #2ecc71; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; border: 1px solid #2ecc71;">Lunas</span>
                            <?php } else { ?>
                                <span style="background: rgba(231, 76, 60, 0.1); color: #e74c3c; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; border: 1px solid #e74c3c;">Ditolak</span>
                            <?php } ?>
                        </td>
                        <td align="center">
                            <?php if($data['status_verifikasi'] == 'Pending'){ ?>
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <a href="proses_iuran.php?id=<?php echo $data['id_bayar']; ?>&status=Lunas" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.65rem;" onclick="return confirm('Verifikasi Lunas?')">
                                        <i class="fas fa-check"></i> Lunas
                                    </a>
                                    <a href="proses_iuran.php?id=<?php echo $data['id_bayar']; ?>&status=Ditolak" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.65rem; border-color: #ff6464; color: #ff6464;" onclick="return confirm('Tolak Pembayaran?')">
                                        <i class="fas fa-times"></i> Tolak
                                    </a>
                                </div>
                            <?php } else { ?>
                                <span style="color: var(--text-dim); font-size: 0.75rem;"><i class="fas fa-check-double"></i> Selesai</span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>