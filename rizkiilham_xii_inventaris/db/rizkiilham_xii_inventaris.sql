-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 17, 2025 at 09:16 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rizkiilham_xii_inventaris`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`) VALUES
(1, 'Elektronik'),
(3, 'ATK'),
(4, 'Pakaian'),
(5, 'Mainan'),
(6, 'Kesehatan'),
(7, 'Buku'),
(8, 'Olahraga'),
(9, 'Aksesoris'),
(10, 'Makanan & Minuman'),
(11, 'Peralatan rumah tangga');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `kategori_barang` int(11) NOT NULL,
  `jumlah_stok` int(11) NOT NULL,
  `harga_barang` double NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `nama_barang`, `kategori_barang`, `jumlah_stok`, `harga_barang`, `tanggal_masuk`, `foto`) VALUES
(1, 'Laptop Lenovo LOQ', 1, 10, 1500000, '2025-11-17', '1763365799_Lenovo LOQ 15IAX9I Review_ Basic PC Gaming on the___.jpg'),
(3, 'HP Samsung A34', 1, 20, 4100000, '2025-11-17', '1763365843_Silicone Silikon Full Back Cover Case SAMSUNG GALAXY A34 5G Soft Case Hitam.jpg'),
(4, 'Printer', 3, 5, 1200000, '2025-11-18', '1763366628_download (7).jpg'),
(5, 'Kaos polos hitam', 4, 40, 60000, '2025-11-19', '1763366657_download (8).jpg'),
(6, 'Puzzle kayu anak', 5, 30, 45000, '2025-11-17', '1763366679_Mainan Kayu Timbul Seri Aneka Hewan - Puzzle Kayu Anak - PK-003.jpg'),
(7, 'Obat batuk anak', 6, 60, 25000, '2025-11-20', '1763366703_Vicks FORMULA 44(sirup obat batuk)anak anak 54ml.jpg'),
(8, 'Novel laskar pelangi', 7, 45, 75000, '2025-11-17', '1763366734_Laskar pelangi.jpg'),
(9, 'Sepatu lari nike', 8, 40, 450000, '2025-11-17', '1763366759_Sepatu Lari Pria Nike Pegasus Plus Black - FQ7262-002 39.jpg'),
(10, 'Gelang emas', 9, 10, 3500000, '2025-11-15', '1763366787_1901 Jewelry Gelang Cuban Lapis Emas Gold.jpg'),
(11, 'Nasi kotak ayam', 10, 100, 20000, '2025-11-18', '1763366812_Nasi Lalapan Ayam Bakar.jpg'),
(12, 'Kulkas LG 2 Pintu', 11, 10, 3500000, '2025-11-17', '1763366838_Kulkas LG 2 Pintu Smart inverter GN-G372SLCB 333 Liter 372SLCB 372.jpg'),
(13, 'Pulpen pilot G2', 3, 60, 15000, '2025-11-17', '1763366910_Pulpen pilot G-2 BL-G2-7 (0_7) per pc.jpg'),
(14, 'Vitamin C', 6, 35, 15000, '2025-11-17', '1763366971_Premium Vector _ Vitamin C Graphic Medicine Bubble on white background Illuestration_ Health care and Medical Concept Design_.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `fullname`, `role`) VALUES
(1, 'admin', '$2a$12$t3FZsJbWvyVZsivuTxhzkufhX4hNXD.zynSObrO02LiKHwOJAfWaO', 'Administrator', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_barang`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`kategori_barang`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
