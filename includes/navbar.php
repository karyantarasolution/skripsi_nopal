<?php
$role = $_SESSION['role'];
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar glass">
    <div class="sidebar-header">
        <img src="/nopal_pkl/assets/img/logo.jpeg" alt="Logo">
        <span>GAPENSI PKL</span>
    </div>
    
    <div class="sidebar-menu">
        <?php if($role == 'admin'): ?>
            <a href="/nopal_pkl/admin/index.php" class="menu-item <?= ($current_page == 'index.php') ? 'active' : '' ?>">
                <i class="fas fa-th-large"></i> Beranda Admin
            </a>
            <a href="/nopal_pkl/admin/data_anggota/index.php" class="menu-item">
                <i class="fas fa-users"></i> Data Anggota
            </a>
            <a href="/nopal_pkl/admin/verifikasi_iuran/index.php" class="menu-item">
                <i class="fas fa-money-check-alt"></i> Verifikasi Iuran
            </a>
            <a href="/nopal_pkl/admin/laporan/index.php" class="menu-item">
                <i class="fas fa-file-pdf"></i> Laporan Cetak
            </a>
            <a href="/nopal_pkl/admin/master_bidang/index.php" class="menu-item">
                <i class="fas fa-briefcase"></i> Master Bidang
            </a>
        <?php else: ?>
            <a href="/nopal_pkl/anggota/index.php" class="menu-item <?= ($current_page == 'index.php') ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a href="/nopal_pkl/anggota/data_usaha.php" class="menu-item">
                <i class="fas fa-building"></i> Profil Usaha
            </a>
            <a href="/nopal_pkl/anggota/iuran/index.php" class="menu-item">
                <i class="fas fa-wallet"></i> Status Iuran
            </a>
            <a href="/nopal_pkl/anggota/kartu_anggota/index.php" class="menu-item">
                <i class="fas fa-id-card"></i> Kartu Digital
            </a>
        <?php endif; ?>
    </div>

    <div style="padding: 20px; border-top: 1px solid var(--glass-border);">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <div style="width: 35px; height: 35px; border-radius: 50%; background: var(--gold); display: flex; align-items: center; justify-content: center; color: var(--primary); font-weight: bold;">
                <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
            </div>
            <div style="overflow: hidden;">
                <p style="font-size: 0.8rem; font-weight: 600; color: var(--white); white-space: nowrap; text-overflow: ellipsis;"><?= $_SESSION['nama'] ?></p>
                <p style="font-size: 0.7rem; color: var(--text-dim); text-transform: capitalize;"><?= $role ?></p>
            </div>
        </div>
        <a href="/nopal_pkl/logout.php" class="btn btn-outline" style="width: 100%; border-radius: 20px; font-size: 0.75rem; text-align: center;">Keluar</a>
    </div>
</aside>

<main class="main-content">
    <div class="glass animate-fade" style="padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-weight: 800; color: var(--white); font-size: 1.4rem;">
            <?= ($role == 'admin') ? 'Admin Control Panel' : 'Anggota Area' ?>
        </h2>
        <div style="color: var(--text-dim); font-size: 0.85rem;">
            <i class="fas fa-calendar-alt" style="color: var(--gold); margin-right: 5px;"></i> <?= date('d F Y') ?>
        </div>
    </div>