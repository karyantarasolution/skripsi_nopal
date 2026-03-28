<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gapensi PKL - Sipos Pelayanan Anggota</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="glass" style="position: fixed; width: 90%; left: 5%; top: 20px; z-index: 1000; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center;">
        <div class="brand" style="display: flex; align-items: center; gap: 15px;">
            <img src="assets/img/logo.jpeg" style="width: 40px; height: 40px; border-radius: 8px;">
            <span style="font-weight: 800; color: var(--gold); letter-spacing: 2px;">GAPENSI PKL</span>
        </div>
        <div class="menu" style="display: flex; gap: 30px;">
            <a href="#beranda" style="color: var(--white); text-decoration: none; font-size: 0.9rem; font-weight: 600;">Beranda</a>
            <a href="#tentang" style="color: var(--white); text-decoration: none; font-size: 0.9rem; font-weight: 600;">Tentang</a>
            <a href="#layanan" style="color: var(--white); text-decoration: none; font-size: 0.9rem; font-weight: 600;">Layanan</a>
            <a href="login.php" class="btn btn-primary" style="padding: 10px 20px; font-size: 0.8rem;">Login Portal</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="hero">
        <div class="hero-content">
            <span class="hero-subtitle" data-aos="fade-up">Professionalism & Integrity</span>
            <h1 class="hero-title" data-aos="fade-up" data-aos-delay="200">Gapensi PKL: Solusi Digital Keanggotaan</h1>
            <p class="hero-desc" data-aos="fade-up" data-aos-delay="400">
                Layanan pendaftaran anggota, iuran, dan informasi kualifikasi badan usaha terintegrasi secara praktis dan modern. Transformasikan bisnis Anda bersama kami.
            </p>
            <div class="hero-btns" data-aos="fade-up" data-aos-delay="600">
                <a href="register.php" class="btn btn-primary">Daftar Sekarang</a>
                <a href="#layanan" class="btn btn-outline">Lihat Layanan</a>
            </div>
        </div>
        <!-- Decorative elements -->
        <div style="position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, var(--gold) 0%, transparent 70%); opacity: 0.03; top: -100px; right: -100px; pointer-events: none;"></div>
    </section>

    <!-- Features Section -->
    <section id="layanan" style="padding: 100px 10%; background: var(--primary-light);">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 2.5rem; color: var(--white); font-weight: 800;" data-aos="fade-down">Layanan Utama Kami</h2>
            <div style="width: 80px; height: 4px; background: var(--gold); margin: 20px auto;"></div>
        </div>

        <div class="stats-grid">
            <div class="stat-card glass" data-aos="flip-left" data-aos-delay="0">
                <div class="stat-icon"><i class="fas fa-id-card"></i></div>
                <h3 style="color: var(--white); margin-bottom: 10px;">Pendaftaran Anggota</h3>
                <p style="color: var(--text-dim); font-size: 0.9rem;">Daftarkan badan usaha Anda dan jadilah bagian dari asosiasi konstruksi terbesar.</p>
            </div>
            <div class="stat-card glass" data-aos="flip-left" data-aos-delay="200">
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                <h3 style="color: var(--white); margin-bottom: 10px;">Iuran Terintegrasi</h3>
                <p style="color: var(--text-dim); font-size: 0.9rem;">Kelola pembayaran iuran tahunan Anda secara digital dengan verifikasi cepat.</p>
            </div>
            <div class="stat-card glass" data-aos="flip-left" data-aos-delay="400">
                <div class="stat-icon"><i class="fas fa-file-pdf"></i></div>
                <h3 style="color: var(--white); margin-bottom: 10px;">Laporan Digital</h3>
                <p style="color: var(--text-dim); font-size: 0.9rem;">Cetak sertifikat dan laporan kualifikasi Anda langsung dalam format PDF profesional.</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" style="padding: 100px 10%;">
        <div style="display: flex; align-items: center; gap: 60px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 300px;" data-aos="fade-right">
                <img src="assets/img/logo.jpeg" style="width: 100%; max-width: 400px; border-radius: 20px; box-shadow: var(--shadow); border: 1px solid var(--glass-border); padding: 50px; background: var(--primary-light);">
            </div>
            <div style="flex: 1.5; min-width: 300px;" data-aos="fade-left">
                <h2 style="font-size: 2.2rem; color: var(--gold); font-weight: 800; margin-bottom: 25px;">Tentang Gapensi PKL</h2>
                <p style="color: var(--text-main); font-size: 1.1rem; margin-bottom: 20px; line-height: 1.8;">
                    Gapensi (Gabungan Pelaksana Konstruksi Nasional Indonesia) berkomitmen untuk memajukan pembangunan nasional melalui pengabdian tulus. 
                </p>
                <p style="color: var(--text-dim); margin-bottom: 30px;">
                    Portal PKL ini hadir untuk menyederhanakan proses administratif bagi seluruh anggota, memastikan transparansi data, dan meningkatkan efisiensi layanan organisasi di era digital.
                </p>
                <a href="login.php" class="btn btn-outline">Pelajari Visi Kami</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="glass" style="margin: 0; padding: 60px 10%; border-top: 1px solid var(--glass-border); text-align: left; border-radius: 0;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; margin-bottom: 40px;">
            <div>
                <h4 style="color: var(--white); margin-bottom: 20px;">GAPENSI PKL</h4>
                <p style="color: var(--text-dim); font-size: 0.85rem;">Membangun bangsa dengan integritas dan profesionalisme tinggi sejak kini dan masa depan.</p>
            </div>
            <div>
                <h4 style="color: var(--white); margin-bottom: 20px;">Navigasi</h4>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="#beranda" style="color: var(--text-dim); text-decoration: none; font-size: 0.85rem;">Beranda</a>
                    <a href="#tentang" style="color: var(--text-dim); text-decoration: none; font-size: 0.85rem;">Tentang Kami</a>
                    <a href="#layanan" style="color: var(--text-dim); text-decoration: none; font-size: 0.85rem;">Layanan</a>
                </div>
            </div>
            <div>
                <h4 style="color: var(--white); margin-bottom: 20px;">Kontak</h4>
                <p style="color: var(--text-dim); font-size: 0.85rem;"><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> Alamat Kantor Cabang Gapensi</p>
                <p style="color: var(--text-dim); font-size: 0.85rem; margin-top: 10px;"><i class="fas fa-phone" style="color: var(--gold);"></i> 0821-xxxx-xxxx</p>
            </div>
        </div>
        <div style="border-top: 1px solid var(--glass-border); padding-top: 20px; text-align: center; color: var(--text-dim); font-size: 0.8rem;">
            &copy; 2026 Gapensi PKL. All Rights Reserved. Designed for Excellence.
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-in-out'
        });
    </script>
</body>
</html>