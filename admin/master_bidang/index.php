<?php 
include '../../includes/header.php';
include '../../includes/navbar.php'; 
include '../../config/koneksi.php';

if($_SESSION['role'] != "admin"){
    header("Location: ../../index.php");
    exit;
}

if(isset($_POST['tambah'])){
    $bidang = mysqli_real_escape_string($koneksi, $_POST['bidang']);
    mysqli_query($koneksi, "INSERT INTO tb_bidang_usaha VALUES(NULL, '$bidang')");
    echo "<script>window.location='index.php';</script>";
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tb_bidang_usaha WHERE id_bidang='$id'");
    echo "<script>window.location='index.php';</script>";
}
?>

<div class="animate-fade">
    <div style="margin-bottom: 30px;">
        <h3 style="color: var(--gold); font-weight: 700;">Master Data Bidang Usaha</h3>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Kelola klasifikasi bidang usaha konstruksi.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        <div class="glass" style="padding: 30px; height: fit-content;">
            <h4 style="color: var(--white); margin-bottom: 20px;"><i class="fas fa-plus-circle" style="color: var(--gold);"></i> Tambah Bidang</h4>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama Bidang Usaha</label>
                    <input type="text" name="bidang" class="form-control" placeholder="Contoh: Konstruksi Jembatan" required>
                </div>
                <button type="submit" name="tambah" class="btn btn-primary" style="width: 100%;">Simpan Data</button>
            </form>
        </div>

        <div class="glass" style="padding: 30px;">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Bidang Usaha</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = mysqli_query($koneksi, "SELECT * FROM tb_bidang_usaha ORDER BY nama_bidang ASC");
                        while($data = mysqli_fetch_array($sql)){
                        ?>
                        <tr>
                            <td align="center"><?php echo $no++; ?></td>
                            <td style="color: var(--white); font-weight: 500;"><?php echo $data['nama_bidang']; ?></td>
                            <td align="center">
                                <a href="index.php?hapus=<?php echo $data['id_bidang']; ?>" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.75rem; border-color: #ff6464; color: #ff6464;" onclick="return confirm('Hapus bidang ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>