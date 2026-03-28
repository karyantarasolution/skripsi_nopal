<?php 
include '../../includes/header.php';
include '../../includes/navbar.php'; 
include '../../config/koneksi.php';

if($_SESSION['role'] != "anggota"){
    header("Location: ../../index.php");
    exit;
}

$user = $_SESSION['username'];
$cek_user = mysqli_query($koneksi, "SELECT id_daftar, nama_perusahaan FROM pendaftaran WHERE username='$user'");
$info_user = mysqli_fetch_array($cek_user);

if(!$info_user){
    echo "<script>alert('Harap lengkapi pendaftaran dulu!'); window.location='../form_pendaftaran/form_pendaftaran.php';</script>";
    exit;
}

if(isset($_POST['kirim'])){
    $id_daftar = $info_user['id_daftar'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];
    $status = 'Pending';
    
    $foto = $_FILES['bukti']['name'];
    $lokasi = $_FILES['bukti']['tmp_name'];
    $nama_baru = date('dmYHis').$foto;
    $folder = "../../assets/img/bukti/";

    if(move_uploaded_file($lokasi, $folder.$nama_baru)){
        $query = "INSERT INTO pembayaran VALUES (NULL, '$id_daftar', '$tanggal', '$jumlah', '$keterangan', '$nama_baru', '$status')";
        $run = mysqli_query($koneksi, $query);

        if($run){
            echo "<script>alert('Pembayaran Berhasil Dikirim, Menunggu Verifikasi.'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal mengirim data database.');</script>";
        }
    } else {
        echo "<script>alert('Gagal upload bukti transfer.');</script>";
    }
}
?>

<div class="container">
    <div class="page-header">
        <h2>Form Pembayaran Iuran</h2>
    </div>

    <div class="card" style="text-align: left;">
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Perusahaan</label>
                <input type="text" class="form-control" value="<?php echo $info_user['nama_perusahaan']; ?>" readonly style="background: #eee;">
            </div>
            <div class="form-group">
                <label>Tanggal Bayar</label>
                <input type="date" name="tanggal" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label>Jumlah Pembayaran (Rp)</label>
                <input type="number" name="jumlah" class="form-control" placeholder="Contoh: 500000" required>
            </div>
            <div class="form-group">
                <label>Keterangan Pembayaran</label>
                <select name="keterangan" class="form-control">
                    <option value="Iuran Pendaftaran Awal">Iuran Pendaftaran Awal</option>
                    <option value="Iuran Tahunan 2024">Iuran Tahunan 2024</option>
                    <option value="Iuran Tahunan 2025">Iuran Tahunan 2025</option>
                    <option value="Sumbangan Wajib">Sumbangan Wajib</option>
                </select>
            </div>
            <div class="form-group">
                <label>Upload Bukti Transfer (JPG/PNG)</label>
                <input type="file" name="bukti" class="form-control" required accept="image/*">
            </div>
            
            <button type="submit" name="kirim" class="btn-login" style="width: auto; padding: 10px 40px;">KIRIM PEMBAYARAN</button>
            <a href="index.php" style="margin-left: 20px; color: red; text-decoration: none;">Batal</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>