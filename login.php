<?php
session_start();
if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){
    if ($_SESSION['role'] == "admin") {
        header("Location: admin/index.php");
    } else {
        header("Location: anggota/index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal - Gapensi PKL</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-wrapper">

    <div class="login-card glass animate-fade">
        <div style="text-align: center; margin-bottom: 30px;">
            <img src="assets/img/logo.jpeg" alt="Logo" style="width: 80px; height: 80px; border-radius: 50%; border: 2px solid var(--gold); padding: 5px; background: white; margin-bottom: 15px;">
            <h2 style="color: var(--white); font-weight: 800; letter-spacing: 1px;">PORTAL MASUK</h2>
            <p style="color: var(--text-dim); font-size: 0.9rem;">Sistem Informasi Gapensi PKL</p>
        </div>

        <?php 
        if(isset($_GET['pesan'])){
            if($_GET['pesan'] == "gagal"){
                echo "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> Username atau Password salah!</div>";
            } else if($_GET['pesan'] == "logout"){
                echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Berhasil keluar sistem.</div>";
            }
        }
        ?>

        <form action="auth.php" method="POST">
            <div class="form-group">
                <label><i class="fas fa-user"></i> USERNAME</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> PASSWORD</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Masuk Aplikasi</button>
        </form>

        <div style="margin-top: 30px; text-align: center; font-size: 0.85rem; color: var(--text-dim);">
            Belum terdaftar? <a href="register.php" style="color: var(--gold); text-decoration: none; font-weight: 600;">Daftar Akun Anggota</a><br>
            <a href="index.php" style="display: inline-block; margin-top: 15px; color: var(--text-dim); text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>
