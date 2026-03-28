-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 28, 2026 at 02:18 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nopal_pkl`
--

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_bayar` int NOT NULL,
  `id_daftar` int NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `keterangan` text NOT NULL,
  `bukti_transfer` varchar(255) NOT NULL,
  `status_verifikasi` enum('Pending','Lunas','Ditolak') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_bayar`, `id_daftar`, `tanggal_bayar`, `jumlah`, `keterangan`, `bukti_transfer`, `status_verifikasi`) VALUES
(2, 6, '2026-01-06', 20000.00, 'Iuran Pendaftaran Awal', '06012026204854kk.jpeg', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id_daftar` int NOT NULL,
  `id_pengguna` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama_perusahaan` varchar(100) NOT NULL,
  `nama_pemilik` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `kualifikasi` enum('Kecil','Menengah','Besar') NOT NULL,
  `bidang_usaha` varchar(100) NOT NULL,
  `tanggal_daftar` date NOT NULL,
  `status` enum('Pending','Aktif','Non-Aktif') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id_daftar`, `id_pengguna`, `username`, `nama_perusahaan`, `nama_pemilik`, `alamat`, `no_hp`, `email`, `kualifikasi`, `bidang_usaha`, `tanggal_daftar`, `status`) VALUES
(6, 2, 'nopal', 'PT. Maju Jayaa', 'Nopal Aswin', 'Adyaksa', '082112332198', 'nopal@gmail.com', 'Menengah', 'Jalan Tol', '2026-01-06', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `peran` enum('admin','anggota') NOT NULL,
  `status_akun` enum('Pending','Aktif','Ditolak') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `username`, `password`, `nama_lengkap`, `peran`, `status_akun`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'Administrator Gapensi', 'admin', 'Pending'),
(2, 'Nopal', '202cb962ac59075b964b07152d234b70', 'Nopal Anggota', 'anggota', 'Aktif'),
(4, 'anto@gmail.com', '202cb962ac59075b964b07152d234b70', 'anto', 'anggota', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `tb_bidang_usaha`
--

CREATE TABLE `tb_bidang_usaha` (
  `id_bidang` int NOT NULL,
  `nama_bidang` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_bidang_usaha`
--

INSERT INTO `tb_bidang_usaha` (`id_bidang`, `nama_bidang`) VALUES
(1, 'Konstruksi Gedung'),
(2, 'Konstruksi Jalan & Jembatan'),
(3, 'Instalasi Mekanikal'),
(4, 'Instalasi Elektrikal'),
(5, 'Jasa Arsitektur'),
(6, 'Tata Lingkungan'),
(7, 'Suplier Material'),
(9, 'Jalan Tol');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_bayar`),
  ADD KEY `id_daftar` (`id_daftar`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id_daftar`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `tb_bidang_usaha`
--
ALTER TABLE `tb_bidang_usaha`
  ADD PRIMARY KEY (`id_bidang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_bayar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id_daftar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_bidang_usaha`
--
ALTER TABLE `tb_bidang_usaha`
  MODIFY `id_bidang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_daftar`) REFERENCES `pendaftaran` (`id_daftar`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
