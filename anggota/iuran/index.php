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
$data_validasi = mysqli_fetch_array($cek_validasi);

if(!$data_validasi || $data_validasi['status'] != 'Aktif'){
    echo "<script>alert('Akses Ditolak! Data Usaha belum diverifikasi Admin.'); window.location='../index.php';</script>";
    exit;
}
?>

<div class="animate-fade">
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="color: var(--gold); font-weight: 700;">Riwayat Pembayaran Iuran</h3>
            <p style="color: var(--text-dim); font-size: 0.9rem;">Daftar transaksi dan status verifikasi iuran keanggotaan.</p>
        </div>
        <a href="tambah_iuran.php" class="btn btn-primary" style="font-size: 0.8rem;">
            <i class="fas fa-plus-circle"></i> Bayar Iuran Baru
        </a>
    </div>

    <div class="glass" style="padding: 30px;">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Tanggal Bayar</th>
                        <th>Keterangan</th>
                        <th>Jumlah</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th width="150">Kuitansi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $id_daftar = $data_validasi['id_daftar'];
                    $no = 1;
                    $sql = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_daftar='$id_daftar' ORDER BY tanggal_bayar DESC");
                    
                    if(mysqli_num_rows($sql) > 0){
                        while($data = mysqli_fetch_array($sql)){
                    ?>
                    <tr>
                        <td align="center"><?php echo $no++; ?></td>
                        <td align="center" style="color: var(--text-dim);"><?php echo date('d/m/Y', strtotime($data['tanggal_bayar'])); ?></td>
                        <td style="color: var(--text-main);"><?php echo $data['keterangan']; ?></td>
                        <td align="right" style="color: var(--gold); font-weight: 600;">Rp <?php echo number_format($data['jumlah'], 0, ',', '.'); ?></td>
                        <td align="center">
                            <a href="../../assets/img/bukti/<?php echo $data['bukti_transfer']; ?>" target="_blank" class="btn btn-outline" style="padding: 5px 12px; font-size: 0.7rem; border-color: var(--secondary); color: var(--secondary);">
                                <i class="fas fa-image"></i> Cek
                            </a>
                        </td>
                        <td align="center">
                            <?php 
                            if($data['status_verifikasi'] == 'Lunas'){
                                echo "<span style='background: rgba(46, 204, 113, 0.1); color: #2ecc71; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; border: 1px solid #2ecc71;'>LUNAS</span>";
                            } else if($data['status_verifikasi'] == 'Ditolak'){
                                echo "<span style='background: rgba(231, 76, 60, 0.1); color: #e74c3c; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; border: 1px solid #e74c3c;'>DITOLAK</span>";
                            } else {
                                echo "<span style='background: rgba(243, 156, 18, 0.1); color: #f39c12; padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; border: 1px solid #f39c12;'>PENDING</span>";
                            }
                            ?>
                        </td>
                        <td align="center">
                            <?php if($data['status_verifikasi'] == 'Lunas') { ?>
                                <a href="cetak_kuitansi.php?id=<?php echo $data['id_bayar']; ?>" target="_blank" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.75rem; border-color: var(--gold); color: var(--gold);">
                                    <i class="fas fa-print"></i> Kuitansi
                                </a>
                            <?php } else { echo "<span style='color: var(--text-dim); opacity: 0.5;'>-</span>"; } ?>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='7' align='center' style='padding: 30px; color: var(--text-dim);'>Belum ada riwayat pembayaran.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>