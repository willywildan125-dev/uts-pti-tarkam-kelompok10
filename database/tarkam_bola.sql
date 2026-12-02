-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261123.5add5a93ad
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 02, 2026 at 10:15 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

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

--
-- Dumping data for table `bertanding`
--

INSERT INTO `bertanding` (`Id_game`, `Id_tim`, `Skor`, `Penalti`) VALUES
(57, 16, NULL, NULL),
(57, 22, NULL, NULL),
(58, 14, NULL, NULL),
(58, 19, NULL, NULL),
(60, 15, NULL, NULL),
(60, 21, NULL, NULL),
(61, 20, NULL, NULL),
(61, 23, NULL, NULL),
(62, 17, NULL, NULL),
(62, 18, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `game`
--
CREATE TABLE `game` (
  `Id_game` int NOT NULL,
  `Ronde` int NOT NULL,
  `Jadwal` datetime NOT NULL,
  `lapangan` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `game`
--

INSERT INTO `game` (`Id_game`, `Ronde`, `Jadwal`, `lapangan`) VALUES
(57, 1, '2026-12-17 19:00:00', 'GBLA'),
(58, 1, '2026-12-03 17:30:00', 'Lapangan Utama'),
(59, 2, '2026-12-10 15:30:00', 'Lapangan Utama'),
(60, 2, '2026-12-10 17:30:00', 'Lapangan Utama'),
(61, 2, '2026-12-10 19:30:00', 'Lapangan Utama'),
(62, 2, '2026-12-10 21:30:00', 'Lapangan Utama'),
(63, 3, '2026-12-17 15:30:00', 'Lapangan Utama'),
(64, 3, '2026-12-17 17:30:00', 'Lapangan Utama'),
(65, 4, '2026-12-24 15:30:00', 'Lapangan Utama');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--
CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `Nama_pemain` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Posisi` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `No_punggung` int NOT NULL,
  `Status` enum('aktif','cedera','sakit') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sanksi` enum('kartu_kuning','kartu_merah') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Id_tim` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemain`
--

INSERT INTO `pemain` (`Id_pemain`, `Nama_pemain`, `Posisi`, `No_punggung`, `Status`, `Sanksi`, `Id_tim`) VALUES
(5, 'Teja Paku Alam', 'Kiper', 14, 'aktif', NULL, 22),
(6, 'Fitrah Maulana', 'Kiper', 81, 'aktif', NULL, 22),
(7, 'Kakang Rudianto', 'Bek', 5, 'aktif', NULL, 22),
(8, 'Eliano Reijnders', 'Bek', 2, 'aktif', NULL, 22),
(9, 'Patricio Matricardi', 'Bek', 48, 'aktif', NULL, 22),
(10, 'Julio Caesar', 'Bek', 4, 'aktif', NULL, 22),
(11, 'Gabriel Mutombo', 'Bek', 3, 'aktif', NULL, 22),
(12, 'Sandy Walsh', 'Bek', 6, 'aktif', NULL, 22),
(13, 'Gakuto Notsuda', 'Gelandang', 17, 'aktif', NULL, 22),
(14, 'Thom Haye', 'Gelandang', 33, 'aktif', NULL, 22),
(15, 'Beckham Putra', 'Gelandang', 7, 'aktif', NULL, 22),
(16, 'Mark Klok', 'Gelandang', 23, 'aktif', NULL, 22),
(17, 'Luciano Guaycochea', 'Gelandang', 8, 'aktif', NULL, 22),
(18, 'Adam Alis', 'Gelandang', 18, 'aktif', NULL, 22),
(19, 'Berguinho Da Silva', 'Gelandang', 97, 'aktif', NULL, 22),
(20, 'Uilliam Barris', 'Penyerang', 94, 'aktif', NULL, 22),
(21, 'Balsa Sekulic', 'Penyerang', 99, 'aktif', NULL, 22),
(22, 'Luka Menalo', 'Penyerang', 9, 'aktif', NULL, 22),
(23, 'Ragnar Oeratmangoen', 'Penyerang', 77, 'aktif', NULL, 22),
(24, 'Mariano Peralta', 'Penyerang', 10, 'aktif', NULL, 22),
(25, 'Andritany', 'Kiper', 26, 'aktif', NULL, 23),
(26, 'Nadeo Argawinata', 'Kiper', 23, 'aktif', NULL, 23),
(27, 'Rio Fahmi', 'Bek', 2, 'aktif', NULL, 23),
(28, 'Pratama Arhan', 'Bek', 18, 'aktif', NULL, 23),
(29, 'Rizky Ridho', 'Bek', 5, 'aktif', NULL, 23),
(30, 'Shayne Elian Jay Pattynama', 'Bek', 25, 'aktif', NULL, 23),
(31, 'Jordi Amat', 'Bek', 21, 'aktif', NULL, 23),
(32, 'Witan Sulaeman', 'Gelandang', 8, 'aktif', NULL, 23),
(33, 'Marselino Ferdinan', 'Gelandang', 10, 'aktif', NULL, 23),
(34, 'Victor Jonson Benjamin Dethan', 'Gelandang', 7, 'aktif', NULL, 23),
(35, 'Stjepan Loncar', 'Gelandang', 33, 'aktif', NULL, 23),
(36, 'Kyohei Yoshino', 'Gelandang', 44, 'aktif', NULL, 23),
(37, 'Fabio Calonego', 'Gelandang', 97, 'aktif', NULL, 23),
(38, 'Rayhan Hannan', 'Gelandang', 58, 'aktif', NULL, 23),
(39, 'Kwon Changhoon', 'Penyerang', 13, 'aktif', NULL, 23),
(40, 'Alexander Thomas Jeremejeff', 'Penyerang', 9, 'aktif', NULL, 23),
(41, 'Ivan Mamot', 'Penyerang', 17, 'aktif', NULL, 23),
(42, 'Eksel Timothy Joseph Runtukahu', 'Penyerang', 98, 'aktif', NULL, 23),
(43, 'Arlyansyah Abdulmanan', 'Gelandang', 11, 'aktif', NULL, 23),
(44, 'Nathan Fariel Kusuma', 'Gelandang', 27, 'aktif', NULL, 23),
(45, 'Diago Dalot', 'Bek', 2, 'aktif', NULL, 14),
(46, 'M. Rashford', 'Penyerang', 9, 'aktif', NULL, 14),
(47, 'J. Zirkzee', 'Penyerang', 11, 'aktif', NULL, 14),
(48, 'M. Cunha', 'Penyerang', 10, 'aktif', NULL, 14),
(49, 'A. Diallo', 'Penyerang', 16, 'aktif', NULL, 14),
(50, 'B. Mbeumo', 'Penyerang', 19, 'aktif', NULL, 14),
(51, 'Benjamin Sesko', 'Penyerang', 30, 'aktif', NULL, 14),
(52, 'K. Mainoo', 'Gelandang', 37, 'aktif', NULL, 14),
(53, 'M. Ugarte', 'Gelandang', 25, 'aktif', NULL, 14),
(54, 'Y. Tielemans', 'Gelandang', 18, 'aktif', NULL, 14),
(55, 'C. Baleba', 'Gelandang', 20, 'aktif', NULL, 14),
(56, 'Bruno Fernandes', 'Gelandang', 8, 'aktif', NULL, 14),
(57, 'M. Mount', 'Gelandang', 7, 'aktif', NULL, 14),
(58, 'P. Dorgu', 'Gelandang', 13, 'aktif', NULL, 14),
(59, 'O. Forson', 'Gelandang', 11, 'aktif', NULL, 14),
(60, 'L. Yoro', 'Bek', 15, 'aktif', NULL, 14),
(61, 'Luke Shaw', 'Bek', 23, 'aktif', NULL, 14),
(62, 'Harry Maguire', 'Bek', 5, 'aktif', NULL, 14),
(63, 'Lisandro Martinez', 'Bek', 6, 'aktif', NULL, 14),
(64, 'S. Lammens', 'Kiper', 1, 'aktif', NULL, 14),
(85, 'Jeremy Doku', 'Penyerang', 11, 'aktif', NULL, 15),
(86, 'Allan Elias', 'Penyerang', 37, 'aktif', NULL, 15),
(87, 'Erling Haaland', 'Penyerang', 9, 'aktif', NULL, 15),
(88, 'Ryan Mccaidoo', 'Penyerang', 56, 'aktif', NULL, 15),
(89, 'Iliman Ndiaye', 'Penyerang', 7, 'aktif', NULL, 15),
(90, 'Nico O\'reilly', 'Gelandang', 33, 'aktif', NULL, 15),
(91, 'Mateo Kovacic', 'Gelandang', 8, 'aktif', NULL, 15),
(92, 'Phil Foden', 'Gelandang', 47, 'aktif', NULL, 15),
(93, 'Enzo Fernandes', 'Gelandang', 17, 'aktif', NULL, 15),
(94, 'Rayan Cherki', 'Gelandang', 10, 'aktif', NULL, 15),
(95, 'Ayyoub Bouaddi', 'Gelandang', 32, 'aktif', NULL, 15),
(96, 'Elliot Anderson', 'Gelandang', 5, 'aktif', NULL, 15),
(97, 'Rayan Ait Nouri', 'Bek', 21, 'aktif', NULL, 15),
(98, 'Kaden Braithwaite', 'Bek', 61, 'aktif', NULL, 15),
(99, 'Marc Guehi', 'Bek', 6, 'aktif', NULL, 15),
(100, 'Ruben Dias', 'Bek', 3, 'aktif', NULL, 15),
(101, 'Abdukodir Khusanov', 'Bek', 45, 'aktif', NULL, 15),
(102, 'Josko Gvardiol', 'Bek', 24, 'aktif', NULL, 15),
(103, 'Matheus Nunes', 'Bek', 27, 'aktif', NULL, 15),
(104, 'Gianluigi Donnarumma', 'Kiper', 1, 'aktif', NULL, 15),
(105, 'Thibaut Courtois', 'Kiper', 1, 'aktif', NULL, 17),
(106, 'Eder Militao', 'Bek', 3, 'aktif', NULL, 17),
(107, 'Antonio Rudiger', 'Bek', 22, 'aktif', NULL, 17),
(108, 'Marc Cucurella', 'Bek', 17, 'aktif', NULL, 17),
(109, 'Tren Alexander Arnold', 'Bek', 12, 'aktif', NULL, 17),
(110, 'Aurelien Tchouameni', 'Gelandang', 14, 'aktif', NULL, 17),
(111, 'Federico Valverde', 'Gelandang', 8, 'aktif', NULL, 17),
(112, 'Alvaro Carreras', 'Bek', 18, 'aktif', NULL, 17),
(113, 'Raul Asencio', 'Bek', 2, 'aktif', NULL, 17),
(114, 'Eduardo Camavinga', 'Gelandang', 6, 'aktif', NULL, 17),
(115, 'Thiago Pitarch', 'Gelandang', 27, 'aktif', NULL, 17),
(116, 'Jude Bellingham', 'Gelandang', 5, 'aktif', NULL, 17),
(117, 'Arda Guler', 'Gelandang', 15, 'aktif', NULL, 17),
(118, 'Bernardo Silva', 'Gelandang', 20, 'aktif', NULL, 17),
(119, 'Ferland Mendy', 'Bek', 23, 'aktif', NULL, 17),
(120, 'Vinicius Junior', 'Penyerang', 7, 'aktif', NULL, 17),
(121, 'Yan Diomande', 'Penyerang', 25, 'aktif', NULL, 17),
(122, 'Rodrygo', 'Penyerang', 11, 'aktif', NULL, 17),
(123, 'Brahim Diaz', 'Penyerang', 21, 'aktif', NULL, 17),
(124, 'Kylian Mbappe', 'Penyerang', 10, 'aktif', NULL, 17),
(125, 'K. Havertz', 'Penyerang', 29, 'aktif', NULL, 18),
(126, 'N. Madueke', 'Penyerang', 20, 'aktif', NULL, 18),
(127, 'C. tzolis', 'Penyerang', 17, 'aktif', NULL, 18),
(128, 'V. Gyoekeres', 'Penyerang', 14, 'aktif', NULL, 18),
(129, 'B. Saka', 'Penyerang', 7, 'aktif', NULL, 18),
(130, 'E. Eze', 'Penyerang', 10, 'aktif', NULL, 18),
(131, 'D. Rice', 'Gelandang', 41, 'aktif', NULL, 18),
(132, 'B. Guimaraes', 'Gelandang', 39, 'aktif', NULL, 18),
(133, 'M. Zubimendi', 'Gelandang', 36, 'aktif', NULL, 18),
(134, 'm. Merino', 'Gelandang', 23, 'aktif', NULL, 18),
(135, 'M. Oedegarrd', 'Gelandang', 8, 'aktif', NULL, 18),
(136, 'M. Lewis Skelly', 'Gelandang', 49, 'aktif', NULL, 18),
(137, 'B. White', 'Bek', 4, 'aktif', NULL, 18),
(138, 'Gabriel', 'Bek', 6, 'aktif', NULL, 18),
(139, 'E. Konsa', 'Bek', 15, 'aktif', NULL, 18),
(140, 'J. Timber', 'Bek', 12, 'aktif', NULL, 18),
(141, 'R. Calafiori', 'Bek', 33, 'aktif', NULL, NULL),
(142, 'W. Saliba', 'Bek', 2, 'aktif', NULL, 18),
(143, 'C. Mosquera', 'Bek', 3, 'aktif', NULL, 18),
(144, 'David Raya', 'Kiper', 1, 'aktif', NULL, 18);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--
CREATE TABLE `staff` (
  `Id_staff` int NOT NULL,
  `Nama_staff` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Jabatan` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Id_tim` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`Id_staff`, `Nama_staff`, `Jabatan`, `Id_tim`) VALUES
(1, 'Igor Tolic', 'head coach', 22);

-- --------------------------------------------------------

--
-- Table structure for table `tim`
--
CREATE TABLE `tim` (
  `id_tim` int NOT NULL,
  `Nama_tim` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asal` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tim`
--

INSERT INTO `tim` (`id_tim`, `Nama_tim`, `asal`, `logo`) VALUES
(14, 'Manchester United', 'Manchester', 'logos/jdp466KlSvGHBXaz2rIspH66aUFf7hDBQKHpHmNw.png'),
(15, 'Manchester City', 'Manchester', 'logos/WEsEmI7Du8mwmKupAPP4qwwmBVFrzRPokf0jl6v6.png'),
(16, 'Barcelona FC', 'Barcelona', 'logos/1GLKNHFstVwTYsy1FvEBlQRC9mPxWG6hPlzfGb14.png'),
(17, 'Real Madrid FC', 'Madrid', 'logos/Kb7xLZBBLOQGcDXeN3XJvRSpeI4XQmNC3qCiMgEI.png'),
(18, 'Arsenal', 'London', 'logos/4sBkORLlEbRMeTjpGL5ea1uBsZdYjNckvBzMKzBs.png'),
(19, 'Chelsea', 'London', 'logos/ziKDPDs4S8De3Sj6GajqAjsXAE01fU9G2qE6cDb8.png'),
(20, 'Bayern Munchen', 'Munchen', 'logos/Vy1xWkt6fmcJDiQQLCem9SvkUpqkt6LIBFZAT0bW.png'),
(21, 'Borussia Dortmund', 'Dortmund', 'logos/Wvd3H443t5ND4Qk8QoTGm2Wky81n3CCgnD28irU8.png'),
(22, 'Persib Bandung', 'Bandung', 'logos/chrJ2CcX12yWQswrfBq7aFX5USwfTHkJp4pNVLqZ.png'),
(23, 'Persija Jakarta', 'Jakarta', 'logos/ctf4HVj7Pn2XK5F9rn9s7oHI2hJEF4Bp2IXy5xtL.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--
CREATE TABLE `user` (
  `Id_user` int NOT NULL,
  `Nama_user` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('operator','manager') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Id_tim` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`Id_user`, `Nama_user`, `password`, `email`, `role`, `Id_tim`) VALUES
(1, 'Operator', '$2y$12$5rnOOoEW9yF6292Z48L5.ONj6K.kZJ2RMaYRTmPqm/PS9WDSVO62a', 'operator@gmail.com', 'operator', NULL),
(6, 'Umuh Muchtar', '$2y$12$zmIbvBbbJgZdPU9xBdtLB.O392o4ATvpizwxh3mIAaDMT8EJ4A0O2', 'persib@gmail.com', 'manager', 22),
(7, 'Mohamad Prapanca', '$2y$12$u61gIYM10I0xnppKXp0b4uzWqoFoVfglH5iF6WLZUYKNcBtdLhxpq', 'persija@gmail.com', 'manager', 23),
(8, 'Joel Glazer', '$2y$12$Hq/jjyI9LAMomquBXqGMTeQeuZfc3qwc3Ci.asHEufUVAHF9a1Nny', 'mu@gmail.com', 'manager', 14),
(9, 'Mansour bin Zayed', '$2y$12$8v.u8LtBP1RAhHR0VQ2dj.ZJPPu64M77g65pDVJQoqLwUn4FC3aIS', 'city@gmail.com', 'manager', 15),
(10, 'Joan Laporta', '$2y$12$YQ1hP53SbCJAyqfTB0nTxe4FnnUUg/wMszzj4Dq4JcBy0cIk.yGxa', 'barcelona@gmail.com', 'manager', 16),
(11, 'Florentino Perez', '$2y$12$OYbYt779zbYdzUSjTaqVEuhgifGP4z9ZmcYdaoZfuA5rUOdeGA04S', 'madrid@gmail.com', 'manager', 17),
(12, 'Jose E. Feliciano', '$2y$12$l02IrQSZRy8/8uSk5waJQODwLc7.c6UJp09FcubkX0SeaX/dhxs5W', 'chelsea@gmail.com', 'manager', 19),
(13, 'Stan Kroenke', '$2y$12$N3J5IqXUNpovatOERdvmQuDdM2J516nF8xSjcrFQhYVr1EQETkH96', 'arsenal@gmail.com', 'manager', 18),
(14, 'Lars ricken', '$2y$12$g0AF98vcM34SzgYsDLDTleFoZcGq69Z.YZNUWT/iGpAuJs.RNrTxK', 'dortmund@gmail.com', 'manager', 21),
(15, 'Herbert Hainer', '$2y$12$1XhyEMRCa5OKtQfgyjL6Gusfvy6XWprLzt0Oe0aQn46NjQt938RPK', 'munchen@gmail.com', 'manager', 20);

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
  MODIFY `Id_game` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pemain`
--
ALTER TABLE `pemain`
  MODIFY `Id_pemain` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `Id_staff` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tim`
--
ALTER TABLE `tim`
  MODIFY `id_tim` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `Id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
