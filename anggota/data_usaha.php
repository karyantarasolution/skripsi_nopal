<?php 
include '../includes/header.php';
include '../includes/navbar.php'; 
include '../config/koneksi.php';

if($_SESSION['role'] != "anggota"){
    header("Location: ../index.php");
    exit;
}

$id_user = $_SESSION['id_pengguna'];
$username = $_SESSION['username'];

$cek_akun = mysqli_fetch_array(mysqli_query($koneksi, "SELECT status_akun FROM pengguna WHERE id_pengguna='$id_user'"));
if($cek_akun['status_akun'] != 'Aktif'){
    echo "<script>alert('Akun belum diverifikasi Admin!'); window.location='index.php';</script>";
    exit;
}

$query_cek = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE id_pengguna='$id_user'");
$data_exist = mysqli_fetch_array($query_cek);
$sudah_ada = mysqli_num_rows($query_cek) > 0;

if(isset($_POST['simpan'])){
    $nama_perusahaan = mysqli_real_escape_string($koneksi, $_POST['nama_perusahaan']);
    $nama_pemilik = mysqli_real_escape_string($koneksi, $_POST['nama_pemilik']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $kualifikasi = mysqli_real_escape_string($koneksi, $_POST['kualifikasi']);
    $bidang_usaha = mysqli_real_escape_string($koneksi, $_POST['bidang_usaha']);
    $tanggal = date('Y-m-d');

    if($sudah_ada){
        $sql = "UPDATE pendaftaran SET nama_perusahaan='$nama_perusahaan', nama_pemilik='$nama_pemilik', alamat='$alamat', no_hp='$no_hp', email='$email', kualifikasi='$kualifikasi', bidang_usaha='$bidang_usaha', status='Pending' WHERE id_pengguna='$id_user'";
    } else {
        $sql = "INSERT INTO pendaftaran (id_pengguna, username, nama_perusahaan, nama_pemilik, alamat, no_hp, email, kualifikasi, bidang_usaha, tanggal_daftar, status) VALUES ('$id_user', '$username', '$nama_perusahaan', '$nama_pemilik', '$alamat', '$no_hp', '$email', '$kualifikasi', '$bidang_usaha', '$tanggal', 'Pending')";
    }

    if(mysqli_query($koneksi, $sql)){
        echo "<script>alert('Data Berhasil Disimpan! Silakan tunggu verifikasi Admin.'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>

<div class="animate-fade">
    <div style="margin-bottom: 30px;">
        <h3 style="color: var(--gold); font-weight: 700;">Profil & Data Usaha</h3>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Pastikan data usaha Anda selalu akurat dan terbaru.</p>
    </div>

    <div class="glass" style="padding: 40px; max-width: 900px;">
        <?php if($sudah_ada && $data_exist['status'] == 'Pending'): ?>
            <div class="alert alert-success glass" style="border-left: 5px solid var(--gold); margin-bottom: 30px;">
                <i class="fas fa-info-circle" style="color: var(--gold);"></i> 
                Data Anda sedang <strong>Dalam Tinjauan Admin</strong>. Perubahan data akan memerlukan verifikasi ulang.
            </div>
        <?php elseif($sudah_ada && $data_exist['status'] == 'Aktif'): ?>
             <div class="alert alert-success glass" style="border-left: 5px solid var(--secondary); margin-bottom: 30px;">
                <i class="fas fa-check-double" style="color: var(--secondary);"></i>
                Profil usaha Anda berstatus <strong>AKTIF / TERVERIFIKASI</strong>.
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div class="form-group">
                    <label>Nama Perusahaan (PT/CV)</label>
                    <input type="text" name="nama_perusahaan" class="form-control" value="<?php echo $sudah_ada ? $data_exist['nama_perusahaan'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap Pemilik</label>
                    <input type="text" name="nama_pemilik" class="form-control" value="<?php echo $sudah_ada ? $data_exist['nama_pemilik'] : ''; ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Alamat Lengkap Kantor</label>
                <textarea name="alamat" class="form-control" rows="3" style="resize: none;" required><?php echo $sudah_ada ? $data_exist['alamat'] : ''; ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div class="form-group">
                    <label>Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" class="form-control" value="<?php echo $sudah_ada ? $data_exist['no_hp'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Email Perusahaan</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $sudah_ada ? $data_exist['email'] : ''; ?>" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div class="form-group">
                    <label>Kualifikasi</label>
                    <select name="kualifikasi" class="form-control">
                        <option value="Kecil" <?php echo ($sudah_ada && $data_exist['kualifikasi']=='Kecil') ? 'selected' : ''; ?>>Kecil</option>
                        <option value="Menengah" <?php echo ($sudah_ada && $data_exist['kualifikasi']=='Menengah') ? 'selected' : ''; ?>>Menengah</option>
                        <option value="Besar" <?php echo ($sudah_ada && $data_exist['kualifikasi']=='Besar') ? 'selected' : ''; ?>>Besar</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Bidang Usaha</label>
                    <select name="bidang_usaha" class="form-control" required>
                        <option value="">-- Pilih Bidang --</option>
                        <?php
                        $sql_bidang = mysqli_query($koneksi, "SELECT * FROM tb_bidang_usaha ORDER BY nama_bidang ASC");
                        while($row = mysqli_fetch_array($sql_bidang)){
                            $sel = ($sudah_ada && $data_exist['bidang_usaha'] == $row['nama_bidang']) ? "selected" : "";
                            echo "<option value='".$row['nama_bidang']."' $sel>".$row['nama_bidang']."</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            
            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <button type="submit" name="simpan" class="btn btn-primary" style="padding: 12px 30px;">Update Data Usaha</button>
                <a href="index.php" class="btn btn-outline" style="padding: 12px 30px; border-color: #ff6464; color: #ff6464;">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>