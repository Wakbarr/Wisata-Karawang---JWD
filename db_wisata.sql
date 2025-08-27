-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 26, 2025 at 06:00 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_wisata`
--

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nomor_identitas` char(16) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `tempat_wisata_id` int NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `pengunjung_dewasa` int NOT NULL DEFAULT '0',
  `pengunjung_anak` int NOT NULL DEFAULT '0',
  `total_bayar` bigint NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id`, `nama_lengkap`, `nomor_identitas`, `no_hp`, `tempat_wisata_id`, `tanggal_kunjungan`, `pengunjung_dewasa`, `pengunjung_anak`, `total_bayar`, `createdAt`) VALUES
(262603, 'Alfian', '', '', 0, '2024-08-15', 0, 0, 3040000, '2024-08-13 22:25:54'),
(298216, 'sss', '', '', 0, '2025-08-26', 0, 0, 1050000, '2025-08-25 20:42:35'),
(629441, 'Zaenal', '', '', 0, '2024-08-15', 0, 0, 6150000, '2024-08-13 22:26:41'),
(850139, 'kahlil', '', '', 0, '2025-08-26', 0, 0, 1020000, '2025-08-25 20:36:36'),
(873514, 'asass', '2121212121212121', '08281212132232', 769343, '2025-08-26', 1, 2, 100000, '2025-08-25 21:12:01'),
(916307, 'Zaenal Alfian', '', '', 0, '2024-08-15', 0, 0, 1050000, '2024-08-13 13:14:44');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan_backup`
--

CREATE TABLE `pemesanan_backup` (
  `id` int NOT NULL DEFAULT '0',
  `nama` varchar(50) NOT NULL,
  `telp` varchar(15) NOT NULL,
  `partisipan` int NOT NULL,
  `tanggal` date NOT NULL,
  `durasi` int NOT NULL,
  `penginapan` tinyint(1) NOT NULL DEFAULT '0',
  `transportasi` tinyint(1) NOT NULL DEFAULT '0',
  `makanan` tinyint(1) NOT NULL DEFAULT '0',
  `tiket` int NOT NULL,
  `subtotal` bigint NOT NULL,
  `total` bigint NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pemesanan_backup`
--

INSERT INTO `pemesanan_backup` (`id`, `nama`, `telp`, `partisipan`, `tanggal`, `durasi`, `penginapan`, `transportasi`, `makanan`, `tiket`, `subtotal`, `total`, `createdAt`) VALUES
(262603, 'Alfian', '081219034353', 2, '2024-08-15', 1, 1, 0, 1, 20000, 1520000, 3040000, '2024-08-13 22:25:54'),
(298216, 'sss', 'ss', 1, '2025-08-26', 1, 1, 0, 0, 50000, 1050000, 1050000, '2025-08-25 20:42:35'),
(629441, 'Zaenal', '0838434', 5, '2024-08-15', 1, 0, 1, 0, 30000, 1230000, 6150000, '2024-08-13 22:26:41'),
(850139, 'kahlil', '0822121', 1, '2025-08-26', 1, 1, 0, 0, 20000, 1020000, 1020000, '2025-08-25 20:36:36'),
(916307, 'Zaenal Alfian', '081219034353', 1, '2024-08-15', 1, 1, 0, 0, 50000, 1050000, 1050000, '2024-08-13 13:14:44');

-- --------------------------------------------------------

--
-- Table structure for table `tempat_wisata`
--

CREATE TABLE `tempat_wisata` (
  `id` int NOT NULL,
  `nama_lokasi` varchar(255) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `harga` int NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tempat_wisata`
--

INSERT INTO `tempat_wisata` (`id`, `nama_lokasi`, `kategori`, `harga`, `lokasi`, `gambar`, `createdAt`) VALUES
(131303, 'Wisata Alam Kaliwungu', 'Populer', 20000, 'Karawang Barat', 'https://i.ibb.co.com/p1BJgFm/kaliwungu.png', '2024-08-13 04:12:05'),
(159133, 'Wisata Bersejarah Candi Jiwa', 'Monumen', 30000, 'Batujaya', 'https://i.ibb.co.com/mtHnDfW/candijiwa.png', '2024-08-10 08:28:07'),
(185692, 'Wisata Bersejarah Candi Jiwa', 'Populer', 30000, 'Batujaya', 'https://i.ibb.co.com/mtHnDfW/candijiwa.png', '2024-08-13 22:28:20'),
(546997, 'Wisata Alam Kaliwungu', 'Alam', 20000, 'Karawang Barat', 'https://i.ibb.co.com/p1BJgFm/kaliwungu.png', '2024-08-10 06:52:48'),
(769343, 'Pantai Tanjung Pakis', 'Populer', 50000, 'Pakisjaya', 'https://i.ibb.co.com/MSTgRyJ/pakis.png', '2024-08-13 04:10:56'),
(904044, 'Pantai Tanjung Pakis', 'Pantai', 50000, 'Pakisjaya', 'https://i.ibb.co.com/MSTgRyJ/pakis.png', '2024-08-10 06:49:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('operator','customer') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `role`) VALUES
(5344, 'Zaenal Alfian', 'zaenal@gmail.com', '$2y$10$inHcZlftOtBKoQDrypUIz.lT0/V9.q1.3251U4EKCWIaMdvdC8SL.', 'operator'),
(5345, 'Operator', 'operator@gmail.com', '$2y$10$RAqwSBAkKHbKJBBXwQ99JegZAymGusDidWd9BQGj/1ofy/AbZ5heC', 'operator'),
(5346, 'kahlil', 'kahlil@gmail.com', '$2y$10$1L8sME8b/naKh8PdP3aGn.82SXOYI6D2RZRKeoWgh6v/Q7ReAiEQa', 'operator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pemesanan_wisata` (`tempat_wisata_id`);

--
-- Indexes for table `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=958132;

--
-- AUTO_INCREMENT for table `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=904045;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5347;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
