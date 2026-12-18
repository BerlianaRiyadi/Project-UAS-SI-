-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 08:55 AM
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
-- Database: `donasi_san`
--

-- --------------------------------------------------------

--
-- Table structure for table `alih_dana`
--

CREATE TABLE `alih_dana` (
  `alih_dana_id` bigint(20) UNSIGNED NOT NULL,
  `kampanye_asal_id` bigint(20) UNSIGNED NOT NULL,
  `kampanye_tujuan_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nominal` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alih_dana`
--

INSERT INTO `alih_dana` (`alih_dana_id`, `kampanye_asal_id`, `kampanye_tujuan_id`, `user_id`, `nominal`, `tanggal`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 2, 70000, '2026-12-06', NULL, '2026-12-06 12:04:36', '2026-12-06 12:04:36');

-- --------------------------------------------------------

--
-- Table structure for table `dokumentasi`
--

CREATE TABLE `dokumentasi` (
  `dokumentasi_id` bigint(20) UNSIGNED NOT NULL,
  `proker_id` bigint(20) UNSIGNED DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donasi`
--

CREATE TABLE `donasi` (
  `donasi_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kampanye_id` bigint(20) UNSIGNED NOT NULL,
  `nama_donatur` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `nominal` bigint(20) UNSIGNED NOT NULL,
  `pesan` text DEFAULT NULL,
  `is_anonim` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donasi`
--

INSERT INTO `donasi` (`donasi_id`, `user_id`, `kampanye_id`, `nama_donatur`, `email`, `no_hp`, `nominal`, `pesan`, `is_anonim`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 'Handy', 'myhandmade.abc@gmail.com', '081359294855', 25000, NULL, 0, '2026-12-06 11:15:39', '2026-12-06 11:15:39'),
(2, 3, 2, 'Handy', 'myhandmade.abc@gmail.com', '081359294855', 50000, NULL, 1, '2026-12-06 11:16:12', '2026-12-06 11:16:12');

-- --------------------------------------------------------

--
-- Table structure for table `kampanye`
--

CREATE TABLE `kampanye` (
  `kampanye_id` bigint(20) UNSIGNED NOT NULL,
  `proker_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `target_dana` bigint(20) UNSIGNED NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('draf','aktif','ditutup') NOT NULL DEFAULT 'draf',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kampanye`
--

INSERT INTO `kampanye` (`kampanye_id`, `proker_id`, `judul`, `deskripsi`, `gambar`, `target_dana`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Dukung Ekspedisi Merah Putih', 'Perlombaan 17 Agustusan di SD terpencil', NULL, 5000000, '2027-08-01', '2027-08-17', 'aktif', NULL, NULL),
(2, 2, 'Dukung Sekolah Nusantara', 'Kegiatan mengajar di sekolah dasar', NULL, 5000000, '2026-12-01', '2026-12-05', 'aktif', NULL, '2026-12-06 11:49:34'),
(3, 3, 'Dukung Seribu Senyum Nusantara', 'Kunjungan ke panti asuhan', NULL, 5000000, '2026-12-06', '2027-03-31', 'aktif', NULL, '2026-12-06 11:49:19');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `laporan_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('kegiatan','keuangan','tahunan') NOT NULL,
  `judul` varchar(150) NOT NULL,
  `periode` varchar(50) DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `status` enum('draf','dipublikasikan') NOT NULL DEFAULT 'draf',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`laporan_id`, `user_id`, `jenis`, `judul`, `periode`, `isi`, `file`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'kegiatan', 'Mengajar dengan Asa Menuju Masa Depan yang tak Luar Biasa', '2026/2027', NULL, 'laporan/2DNUkHq5J0m89aYsdAOecvLxV9rwQO95610o6hY1.pdf', 'draf', '2026-12-07 06:28:25', '2026-12-07 06:28:25');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `pembayaran_id` bigint(20) UNSIGNED NOT NULL,
  `donasi_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` varchar(100) NOT NULL,
  `metode` varchar(50) DEFAULT NULL,
  `status` enum('pending','berhasil','gagal','kedaluwarsa') NOT NULL DEFAULT 'pending',
  `snap_token` varchar(255) DEFAULT NULL,
  `waktu_bayar` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`pembayaran_id`, `donasi_id`, `order_id`, `metode`, `status`, `snap_token`, `waktu_bayar`, `created_at`, `updated_at`) VALUES
(1, 1, 'SAN-1-1796580939', 'QRIS', 'berhasil', NULL, '2026-12-06 18:15:51', '2026-12-06 11:15:39', '2026-12-06 11:15:51'),
(2, 2, 'SAN-2-1796580972', 'QRIS', 'berhasil', NULL, '2026-12-06 18:16:17', '2026-12-06 11:16:12', '2026-12-06 11:16:17');

-- --------------------------------------------------------

--
-- Table structure for table `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `pengeluaran_id` bigint(20) UNSIGNED NOT NULL,
  `kampanye_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `nominal` bigint(20) UNSIGNED NOT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengeluaran`
--

INSERT INTO `pengeluaran` (`pengeluaran_id`, `kampanye_id`, `user_id`, `tanggal`, `keterangan`, `nominal`, `bukti`, `created_at`, `updated_at`) VALUES
(1, 2, 2, '2026-12-06', 'Beli Spidok', 5000, NULL, '2026-12-06 11:44:20', '2026-12-06 11:44:20');

-- --------------------------------------------------------

--
-- Table structure for table `profil_komunitas`
--

CREATE TABLE `profil_komunitas` (
  `profil_id` bigint(20) UNSIGNED NOT NULL,
  `nama_komunitas` varchar(100) NOT NULL,
  `tentang` text DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proker`
--

CREATE TABLE `proker` (
  `proker_id` bigint(20) UNSIGNED NOT NULL,
  `nama_proker` varchar(150) NOT NULL,
  `deskripsi` text NOT NULL,
  `lokasi` varchar(150) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('rencana','berjalan','selesai') NOT NULL DEFAULT 'rencana',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `proker`
--

INSERT INTO `proker` (`proker_id`, `nama_proker`, `deskripsi`, `lokasi`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Ekspedisi Merah Putih', 'Perlombaan 17 Agustusan di SD terpencil', 'Kediri', '2027-08-01', '2027-08-17', 'rencana', NULL, NULL),
(2, 'Sekolah Nusantara', 'Kegiatan mengajar di sekolah dasar', 'Kediri', '2026-12-01', '2027-01-31', 'berjalan', NULL, NULL),
(3, 'Seribu Senyum Nusantara', 'Kunjungan ke panti asuhan', 'Kediri', '2027-03-01', '2027-03-31', 'rencana', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `struktur`
--

CREATE TABLE `struktur` (
  `struktur_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `role` enum('donatur','pengurus','bendahara') NOT NULL DEFAULT 'donatur',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `nama`, `email`, `password`, `no_hp`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Berliana Damayanti Riyadi', 'damayantiberliana86@gmail.com', '$2y$12$i14qkTngaqpjZENPlRHm3u/w0BEz9QL7Nb3aYbAu9lVIQd6FA/BHy', '087851553478', 'pengurus', NULL, '2026-12-03 10:38:00', '2026-12-03 10:38:00'),
(2, 'Lin', 'berlinlin04@gmail.com', '$2y$12$i0AH1LR.VqShCECwfMHi4.DGTlubVBeA4momMd94hx5clW5C3K.Dq', '082232304477', 'bendahara', NULL, '2026-12-03 10:51:43', '2026-12-03 10:51:43'),
(3, 'Handy', 'myhandmade.abc@gmail.com', '$2y$12$8yvL2HN2Shj7EP/0uSsp7.h1B76sHhYEoAsIEXIRBYspcKLL326R2', '081359294855', 'donatur', NULL, '2026-12-03 10:52:54', '2026-12-03 10:52:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alih_dana`
--
ALTER TABLE `alih_dana`
  ADD PRIMARY KEY (`alih_dana_id`),
  ADD KEY `proker_asal_id` (`kampanye_asal_id`,`kampanye_tujuan_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_alih_dana_kampanye_tujuan` (`kampanye_tujuan_id`);

--
-- Indexes for table `dokumentasi`
--
ALTER TABLE `dokumentasi`
  ADD PRIMARY KEY (`dokumentasi_id`),
  ADD KEY `fk_dok_proker` (`proker_id`);

--
-- Indexes for table `donasi`
--
ALTER TABLE `donasi`
  ADD PRIMARY KEY (`donasi_id`),
  ADD KEY `user_id` (`user_id`,`kampanye_id`),
  ADD KEY `kampanye_id` (`kampanye_id`);

--
-- Indexes for table `kampanye`
--
ALTER TABLE `kampanye`
  ADD PRIMARY KEY (`kampanye_id`),
  ADD KEY `proker_id` (`proker_id`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`laporan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`pembayaran_id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD UNIQUE KEY `donasi_id_2` (`donasi_id`),
  ADD KEY `donasi_id` (`donasi_id`);

--
-- Indexes for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`pengeluaran_id`),
  ADD KEY `proker_id` (`kampanye_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `profil_komunitas`
--
ALTER TABLE `profil_komunitas`
  ADD PRIMARY KEY (`profil_id`);

--
-- Indexes for table `proker`
--
ALTER TABLE `proker`
  ADD PRIMARY KEY (`proker_id`);

--
-- Indexes for table `struktur`
--
ALTER TABLE `struktur`
  ADD PRIMARY KEY (`struktur_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alih_dana`
--
ALTER TABLE `alih_dana`
  MODIFY `alih_dana_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dokumentasi`
--
ALTER TABLE `dokumentasi`
  MODIFY `dokumentasi_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donasi`
--
ALTER TABLE `donasi`
  MODIFY `donasi_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kampanye`
--
ALTER TABLE `kampanye`
  MODIFY `kampanye_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `laporan_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `pembayaran_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `pengeluaran_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `profil_komunitas`
--
ALTER TABLE `profil_komunitas`
  MODIFY `profil_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `proker`
--
ALTER TABLE `proker`
  MODIFY `proker_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `struktur`
--
ALTER TABLE `struktur`
  MODIFY `struktur_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alih_dana`
--
ALTER TABLE `alih_dana`
  ADD CONSTRAINT `alih_dana_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`),
  ADD CONSTRAINT `fk_alih_dana_kampanye_asal` FOREIGN KEY (`kampanye_asal_id`) REFERENCES `kampanye` (`kampanye_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alih_dana_kampanye_tujuan` FOREIGN KEY (`kampanye_tujuan_id`) REFERENCES `kampanye` (`kampanye_id`) ON UPDATE CASCADE;

--
-- Constraints for table `dokumentasi`
--
ALTER TABLE `dokumentasi`
  ADD CONSTRAINT `fk_dok_proker` FOREIGN KEY (`proker_id`) REFERENCES `proker` (`proker_id`) ON DELETE SET NULL;

--
-- Constraints for table `donasi`
--
ALTER TABLE `donasi`
  ADD CONSTRAINT `donasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`),
  ADD CONSTRAINT `donasi_ibfk_2` FOREIGN KEY (`kampanye_id`) REFERENCES `kampanye` (`kampanye_id`);

--
-- Constraints for table `kampanye`
--
ALTER TABLE `kampanye`
  ADD CONSTRAINT `kampanye_ibfk_1` FOREIGN KEY (`proker_id`) REFERENCES `proker` (`proker_id`) ON UPDATE CASCADE;

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`donasi_id`) REFERENCES `donasi` (`donasi_id`);

--
-- Constraints for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD CONSTRAINT `fk_pengeluaran_kampanye` FOREIGN KEY (`kampanye_id`) REFERENCES `kampanye` (`kampanye_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `pengeluaran_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
