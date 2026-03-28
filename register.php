<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota - Gapensi PKL</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-wrapper">

    <div class="login-card glass animate-fade" style="max-width: 800px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <img src="assets/img/logo.jpeg" alt="Logo" style="width: 70px; height: 70px; border-radius: 50%; border: 2px solid var(--gold); padding: 5px; background: white; margin-bottom: 10px;">
            <h2 style="color: var(--white); font-weight: 800; letter-spacing: 1px;">PENDAFTARAN ANGGOTA</h2>
            <p style="color: var(--text-dim); font-size: 0.9rem;">Lengkapi data akun dan usaha Anda di bawah ini</p>
        </div>

        <?php
        include 'config/koneksi.php';
        if(isset($_POST['daftar'])){
            // Data Akun
            $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
            $username = mysqli_real_escape_string($koneksi, $_POST['username']);
            $password = $_POST['password'];
            $konfirmasi = $_POST['konfirmasi'];
            
            // Data Usaha
            $nama_perusahaan = mysqli_real_escape_string($koneksi, $_POST['nama_perusahaan']);
            $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
            $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
            $email = mysqli_real_escape_string($koneksi, $_POST['email']);
            $kualifikasi = mysqli_real_escape_string($koneksi, $_POST['kualifikasi']);
            $bidang_usaha = mysqli_real_escape_string($koneksi, $_POST['bidang_usaha']);
            $tanggal_daftar = date('Y-m-d');

            if($password == $konfirmasi){
                $pass_enc = md5($password);
                
                // Cek username
                $cek = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username='$username'");
                if(mysqli_num_rows($cek) == 0){
                    
                    mysqli_begin_transaction($koneksi);
                    try {
                        // 1. Insert ke tabel pengguna
                        $sql_user = "INSERT INTO pengguna (username, password, nama_lengkap, peran, status_akun) 
                                    VALUES ('$username', '$pass_enc', '$nama_lengkap', 'anggota', 'Pending')";
                        mysqli_query($koneksi, $sql_user);
                        $id_pengguna = mysqli_insert_id($koneksi);

                        // 2. Insert ke tabel pendaftaran
                        $sql_daftar = "INSERT INTO pendaftaran (id_pengguna, username, nama_perusahaan, nama_pemilik, alamat, no_hp, email, kualifikasi, bidang_usaha, tanggal_daftar, status) 
                                      VALUES ('$id_pengguna', '$username', '$nama_perusahaan', '$nama_lengkap', '$alamat', '$no_hp', '$email', '$kualifikasi', '$bidang_usaha', '$tanggal_daftar', 'Pending')";
                        mysqli_query($koneksi, $sql_daftar);

                        mysqli_commit($koneksi);
                        echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Pendaftaran Berhasil! Silakan <a href='login.php' style='color:inherit; font-weight:bold;'>Login</a> dan tunggu aktivasi Admin.</div>";
                    } catch (Exception $e) {
                        mysqli_rollback($koneksi);
                        echo "<div class='alert alert-error'><i class='fas fa-times-circle'></i> Gagal mendaftar: " . $e->getMessage() . "</div>";
                    }
                } else {
                    echo "<div class='alert alert-error'><i class='fas fa-exclamation-triangle'></i> Username sudah digunakan. Silakan pilih yang lain.</div>";
                }
            } else {
                echo "<div class='alert alert-error'><i class='fas fa-lock'></i> Konfirmasi password tidak cocok.</div>";
            }
        }
        ?>

        <form action="" method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <!-- Kolom Kiri: Akun -->
                <div>
                    <h4 style="color: var(--gold); margin-bottom: 20px; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">Informasi Akun</h4>
                    <div class="form-group">
                        <label>Nama Lengkap Pemilik</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama sesuai KTP" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Contoh: nopal123" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="form-group">
                        <label>Ulangi Password</label>
                        <input type="password" name="konfirmasi" class="form-control" placeholder="Ketik ulang password" required>
                    </div>
                </div>

                <!-- Kolom Kanan: Usaha -->
                <div>
                    <h4 style="color: var(--gold); margin-bottom: 20px; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">Informasi Usaha</h4>
                    <div class="form-group">
                        <label>Nama Perusahaan (PT/CV)</label>
                        <input type="text" name="nama_perusahaan" class="form-control" placeholder="Contoh: PT. Maju Bersama" required>
                    </div>
                    <div class="form-group">
                        <label>Bidang Usaha</label>
                        <select name="bidang_usaha" class="form-control" required style="appearance: none;">
                            <option value="">-- Pilih Bidang --</option>
                            <?php 
                            $bidang = mysqli_query($koneksi, "SELECT * FROM tb_bidang_usaha ORDER BY nama_bidang ASC");
                            while($b = mysqli_fetch_assoc($bidang)){
                                echo "<option value='".$b['nama_bidang']."'>".$b['nama_bidang']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Kualifikasi</label>
                            <select name="kualifikasi" class="form-control" required>
                                <option value="Kecil">Kecil</option>
                                <option value="Menengah">Menengah</option>
                                <option value="Besar">Besar</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nomor HP/WA</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08xxxx" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email Perusahaan</label>
                        <input type="email" name="email" class="form-control" placeholder="perusahaan@mail.com" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="2" style="resize: none;" placeholder="Alamat kantor..." required></textarea>
                    </div>
                </div>
            </div>

            <button type="submit" name="daftar" class="btn btn-primary" style="width: 100%; margin-top: 20px; font-weight: 800;">Daftar Menjadi Anggota</button>
        </form>

        <div style="margin-top: 30px; text-align: center; font-size: 0.85rem; color: var(--text-dim);">
            Sudah terdaftar? <a href="login.php" style="color: var(--gold); text-decoration: none; font-weight: 600;">Log In Disini</a>
        </div>
    </div>

</body>
</html>