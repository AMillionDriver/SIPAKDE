-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 22, 2026 at 08:53 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kependudukan`
--

-- --------------------------------------------------------

--
-- Table structure for table `nagari`
--

CREATE TABLE `nagari` (
  `id_nagari` int(11) NOT NULL,
  `kode_nagari` varchar(20) NOT NULL,
  `nama_nagari` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `nama_wali_nagari` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nagari`
--

INSERT INTO `nagari` (`id_nagari`, `kode_nagari`, `nama_nagari`, `kecamatan`, `alamat`, `nama_wali_nagari`, `telepon`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 'n0001', 'Padang Air Dingin', 'Sangir Jujuan', NULL, NULL, NULL, NULL, 'Aktif', '2026-07-21 20:46:28', '2026-07-21 20:46:28'),
(2, 'n0002', 'Lubuk Malako', 'Sangir Jujuan', NULL, NULL, NULL, NULL, 'Aktif', '2026-07-21 20:46:58', '2026-07-21 20:46:58'),
(3, 'n0003', 'Bidar Alam', 'Sangir Jujuan', NULL, NULL, NULL, NULL, 'Aktif', '2026-07-21 20:47:17', '2026-07-21 20:47:17'),
(4, 'n0004', 'Padang Limau Sundai', 'Sangir Jujuan', NULL, NULL, NULL, NULL, 'Aktif', '2026-07-21 20:47:38', '2026-07-21 21:14:21'),
(5, 'n0005', 'Padang Gantiang', 'Sangir Jujuan', NULL, NULL, NULL, NULL, 'Aktif', '2026-07-21 20:48:14', '2026-07-21 20:48:14');

-- --------------------------------------------------------

--
-- Table structure for table `rekap_penduduk`
--

CREATE TABLE `rekap_penduduk` (
  `id_rekap` int(11) NOT NULL,
  `id_nagari` int(11) NOT NULL,
  `bulan_tahun` date NOT NULL,
  `jml_kk_awal` int(11) DEFAULT 0,
  `jml_pdd_lk_awal` int(11) DEFAULT 0,
  `jml_pdd_pr_awal` int(11) DEFAULT 0,
  `jml_pdd_total_awal` int(11) DEFAULT 0,
  `lahir_lk` int(11) DEFAULT 0,
  `lahir_pr` int(11) DEFAULT 0,
  `datang_lk` int(11) DEFAULT 0,
  `datang_pr` int(11) DEFAULT 0,
  `meninggal_lk` int(11) DEFAULT 0,
  `meninggal_pr` int(11) DEFAULT 0,
  `pindah_lk` int(11) DEFAULT 0,
  `pindah_pr` int(11) DEFAULT 0,
  `jml_kk_akhir` int(11) DEFAULT 0,
  `jml_pdd_lk_akhir` int(11) DEFAULT 0,
  `jml_pdd_pr_akhir` int(11) DEFAULT 0,
  `jml_pdd_total_akhir` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rekap_penduduk`
--

INSERT INTO `rekap_penduduk` (`id_rekap`, `id_nagari`, `bulan_tahun`, `jml_kk_awal`, `jml_pdd_lk_awal`, `jml_pdd_pr_awal`, `jml_pdd_total_awal`, `lahir_lk`, `lahir_pr`, `datang_lk`, `datang_pr`, `meninggal_lk`, `meninggal_pr`, `pindah_lk`, `pindah_pr`, `jml_kk_akhir`, `jml_pdd_lk_akhir`, `jml_pdd_pr_akhir`, `jml_pdd_total_akhir`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-07-01', 923, 1569, 1498, 3067, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, '2026-07-22 03:50:23', '2026-07-22 05:00:42'),
(2, 2, '2026-07-01', 1740, 2616, 2449, 5065, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, '2026-07-22 03:51:44', '2026-07-22 04:37:03'),
(3, 3, '2026-07-01', 1038, 1737, 1727, 3464, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, '2026-07-22 03:52:33', '2026-07-22 04:36:51'),
(4, 4, '2026-07-01', 390, 806, 808, 1614, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-07-22 04:15:32', '2026-07-22 04:36:26'),
(5, 5, '2026-07-01', 352, 639, 602, 1241, 2, 0, 0, 0, 1, 2, 0, 0, 0, 0, 0, 0, '2026-07-22 04:16:35', '2026-07-22 04:36:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `id_nagari` int(11) DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','nagari','pimpinan') NOT NULL DEFAULT 'nagari',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `nagari`
--
ALTER TABLE `nagari`
  ADD PRIMARY KEY (`id_nagari`),
  ADD UNIQUE KEY `kode_nagari` (`kode_nagari`);

--
-- Indexes for table `rekap_penduduk`
--
ALTER TABLE `rekap_penduduk`
  ADD PRIMARY KEY (`id_rekap`),
  ADD UNIQUE KEY `id_nagari` (`id_nagari`,`bulan_tahun`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_users_nagari` (`id_nagari`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `nagari`
--
ALTER TABLE `nagari`
  MODIFY `id_nagari` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rekap_penduduk`
--
ALTER TABLE `rekap_penduduk`
  MODIFY `id_rekap` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rekap_penduduk`
--
ALTER TABLE `rekap_penduduk`
  ADD CONSTRAINT `fk_rekap_nagari` FOREIGN KEY (`id_nagari`) REFERENCES `nagari` (`id_nagari`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_nagari` FOREIGN KEY (`id_nagari`) REFERENCES `nagari` (`id_nagari`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
