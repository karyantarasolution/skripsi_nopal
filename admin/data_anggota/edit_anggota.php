<?php 
include '../../includes/header.php';
include '../../includes/navbar.php'; 
include '../../config/koneksi.php';

if($_SESSION['role'] != "admin"){
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE id_daftar='$id'"));

if(isset($_POST['update'])){
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $nama_pemilik = $_POST['nama_pemilik'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $kualifikasi = $_POST['kualifikasi'];
    $bidang_usaha = $_POST['bidang_usaha'];
    $status = $_POST['status'];

    $query = "UPDATE pendaftaran SET nama_perusahaan='$nama_perusahaan', nama_pemilik='$nama_pemilik', alamat='$alamat', no_hp='$no_hp', kualifikasi='$kualifikasi', bidang_usaha='$bidang_usaha', status='$status' WHERE id_daftar='$id'";
    $run = mysqli_query($koneksi, $query);

    if($run){
        echo "<script>alert('Data Berhasil Diupdate'); window.location='index.php';</script>";
    }
}
?>

<div class="container">
    <div class="page-header">
        <h2>Edit Data Anggota</h2>
    </div>

    <div class="card" style="text-align: left;">
        <form action="" method="POST">
            <div class="form-group">
                <label>Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" class="form-control" value="<?php echo $data['nama_perusahaan']; ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Pemilik</label>
                <input type="text" name="nama_pemilik" class="form-control" value="<?php echo $data['nama_pemilik']; ?>" required>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?php echo $data['alamat']; ?></textarea>
            </div>
            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?php echo $data['no_hp']; ?>">
            </div>
            <div class="form-group">
                <label>Kualifikasi</label>
                <select name="kualifikasi" class="form-control">
                    <option value="Kecil" <?php if($data['kualifikasi']=='Kecil') echo 'selected'; ?>>Kecil</option>
                    <option value="Menengah" <?php if($data['kualifikasi']=='Menengah') echo 'selected'; ?>>Menengah</option>
                    <option value="Besar" <?php if($data['kualifikasi']=='Besar') echo 'selected'; ?>>Besar</option>
                </select>
            </div>
            <div class="form-group">
                <label>Bidang Usaha</label>
                <select name="bidang_usaha" class="form-control">
                    <option value="Konstruksi Gedung" <?php if($data['bidang_usaha']=='Konstruksi Gedung') echo 'selected'; ?>>Konstruksi Gedung</option>
                    <option value="Konstruksi Jalan & Jembatan" <?php if($data['bidang_usaha']=='Konstruksi Jalan & Jembatan') echo 'selected'; ?>>Konstruksi Jalan & Jembatan</option>
                    <option value="Instalasi Mekanikal" <?php if($data['bidang_usaha']=='Instalasi Mekanikal') echo 'selected'; ?>>Instalasi Mekanikal</option>
                    <option value="Instalasi Elektrikal" <?php if($data['bidang_usaha']=='Instalasi Elektrikal') echo 'selected'; ?>>Instalasi Elektrikal</option>
                    <option value="Jasa Arsitektur" <?php if($data['bidang_usaha']=='Jasa Arsitektur') echo 'selected'; ?>>Jasa Arsitektur</option>
                    <option value="Tata Lingkungan" <?php if($data['bidang_usaha']=='Tata Lingkungan') echo 'selected'; ?>>Tata Lingkungan</option>
                    <option value="Suplier Material" <?php if($data['bidang_usaha']=='Suplier Material') echo 'selected'; ?>>Suplier Material</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status Keanggotaan</label>
                <select name="status" class="form-control">
                    <option value="Aktif" <?php if($data['status']=='Aktif') echo 'selected'; ?>>Aktif</option>
                    <option value="Pending" <?php if($data['status']=='Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Non-Aktif" <?php if($data['status']=='Non-Aktif') echo 'selected'; ?>>Non-Aktif</option>
                </select>
            </div>
            <button type="submit" name="update" class="btn-login" style="width: auto;">SIMPAN PERUBAHAN</button>
            <a href="index.php" style="color: red; margin-left: 20px; text-decoration: none;">Batal</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>