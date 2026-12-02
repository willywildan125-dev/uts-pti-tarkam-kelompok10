-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261123.5add5a93ad
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 02, 2026 at 06:39 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tarkam_bola`
--

-- --------------------------------------------------------

--
-- Table structure for table `bertanding`
--
CREATE TABLE `bertanding` (
  `Id_game` int NOT NULL,
  `Id_tim` int NOT NULL,
  `Skor` int DEFAULT NULL,
  `Penalti` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `game`
--
CREATE TABLE `game` (
  `Id_game` int NOT NULL,
  `Ronde` int NOT NULL,
  `Jadwal` datetime NOT NULL,
  `lapangan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--
CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_12_01_000001_add_logo_to_tim_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pemain`
--
CREATE TABLE `pemain` (
  `Id_pemain` int NOT NULL,
  `Nama_pemain` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Posisi` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `No_punggung` int NOT NULL,
  `Status` enum('aktif','cedera','sakit') COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sanksi` enum('kartu_kuning','kartu_merah') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Id_tim` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--
CREATE TABLE `staff` (
  `Id_staff` int NOT NULL,
  `Nama_staff` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Jabatan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Id_tim` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tim`
--
CREATE TABLE `tim` (
  `id_tim` int NOT NULL,
  `Nama_tim` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `asal` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tim`
--

INSERT INTO `tim` (`id_tim`, `Nama_tim`, `asal`, `logo`) VALUES
(7, 'Bali United', 'Bali', 'logos/IW1FBvplxrEVAcLzNadZv4E1jF8Y2XvnnSN6Rxy4.png'),
(8, 'Borneo FC', 'Borneo', 'logos/Ah7c5GssivVsTUONs7vmt2cyy3gp4xyvobbeyiII.png'),
(9, 'PSIM', 'Yogyakarta', 'logos/UdPhW6qQj9yCKeRZSWhX2BaObDVP23XzOEEMRHH2.png'),
(10, 'Persebaya', 'Surabaya', 'logos/izCs4Aok3e17MelWP61t19vsAeQjSjDjskgJSsI3.png'),
(11, 'Malut United', 'Maluku Utara', 'logos/6cjXDsQF4gz86o2tDOpLsrXiSZIh9vl8d2yzb6II.png'),
(12, 'Persita', 'Tanggerang', 'logos/Dh0X3W2aUJEWWFU0wyWUUoPFOkG8yjKkP4xllWwy.png'),
(13, 'Persib', 'Bandung', 'logos/qrcQPecmjDJqYBlHfdf5LZHfRG8jFIOJsaNjCRNL.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--
CREATE TABLE `user` (
  `Id_user` int NOT NULL,
  `Nama_user` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('operator','manager') COLLATE utf8mb4_unicode_ci NOT NULL,
  `Id_tim` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`Id_user`, `Nama_user`, `password`, `email`, `role`, `Id_tim`) VALUES
(1, 'Operator', '$2y$12$5rnOOoEW9yF6292Z48L5.ONj6K.kZJ2RMaYRTmPqm/PS9WDSVO62a', 'operator@gmail.com', 'operator', NULL),
(3, 'Persib', '$2y$12$zC9G2z2hrakB8X.h8FnxNeQMUCc.JHRIyFoBSapfARXpDz7NAn8w6', 'persib@gmail.com', 'manager', NULL),
(4, 'persija', '$2y$12$CFcRU1HUUaEtUVRzrS5kC.Jx.1f8NVyMaw1u4eyuxeWoqR8vg2fX.', 'persija@gmail.com', 'manager', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bertanding`
--
ALTER TABLE `bertanding`
  ADD PRIMARY KEY (`Id_game`,`Id_tim`),
  ADD KEY `bertanding_id_tim_foreign` (`Id_tim`);

--
-- Indexes for table `game`
--
ALTER TABLE `game`
  ADD PRIMARY KEY (`Id_game`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pemain`
--
ALTER TABLE `pemain`
  ADD PRIMARY KEY (`Id_pemain`),
  ADD UNIQUE KEY `pemain_nama_pemain_unique` (`Nama_pemain`),
  ADD KEY `pemain_id_tim_foreign` (`Id_tim`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`Id_staff`),
  ADD KEY `staff_id_tim_foreign` (`Id_tim`);

--
-- Indexes for table `tim`
--
ALTER TABLE `tim`
  ADD PRIMARY KEY (`id_tim`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`Id_user`),
  ADD UNIQUE KEY `user_email_unique` (`email`),
  ADD KEY `user_id_tim_foreign` (`Id_tim`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `game`
--
ALTER TABLE `game`
  MODIFY `Id_game` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pemain`
--
ALTER TABLE `pemain`
  MODIFY `Id_pemain` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `Id_staff` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tim`
--
ALTER TABLE `tim`
  MODIFY `id_tim` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `Id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bertanding`
--
ALTER TABLE `bertanding`
  ADD CONSTRAINT `bertanding_id_game_foreign` FOREIGN KEY (`Id_game`) REFERENCES `game` (`Id_game`) ON DELETE CASCADE,
  ADD CONSTRAINT `bertanding_id_tim_foreign` FOREIGN KEY (`Id_tim`) REFERENCES `tim` (`id_tim`) ON DELETE RESTRICT;

--
-- Constraints for table `pemain`
--
ALTER TABLE `pemain`
  ADD CONSTRAINT `pemain_id_tim_foreign` FOREIGN KEY (`Id_tim`) REFERENCES `tim` (`id_tim`) ON DELETE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_id_tim_foreign` FOREIGN KEY (`Id_tim`) REFERENCES `tim` (`id_tim`) ON DELETE CASCADE;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_id_tim_foreign` FOREIGN KEY (`Id_tim`) REFERENCES `tim` (`id_tim`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
