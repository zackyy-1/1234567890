-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 22, 2026 at 03:09 PM
-- Server version: 8.0.30
-- PHP Version: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_ukk`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `jumlah` int NOT NULL,
  `harga_beli` int NOT NULL,
  `harga_jual` int NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `nama_barang`, `jumlah`, `harga_beli`, `harga_jual`, `deleted_at`) VALUES
(1, 'Oli mesin', 10, 10000, 0, NULL),
(2, 'Kampas Rem', 10, 200000, 250000, NULL),
(3, 'Ban Dalam', 9, 35000, 50000, NULL),
(4, 'Ban Luar', 9, 70000, 100000, NULL),
(5, 'Busi', 7, 20000, 30000, NULL),
(6, 'Aki', 10, 300000, 500000, NULL),
(7, 'VGA', 9, 100000, 120000, NULL),
(8, 'Ram 200TB', 5, 2000000, 3000000, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int NOT NULL,
  `id_user` int NOT NULL,
  `nama` varchar(20) NOT NULL,
  `keluhan` varchar(255) NOT NULL,
  `merk_leptop` varchar(20) NOT NULL,
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `biaya_jasa` int DEFAULT '0',
  `tanggal_datang` date NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `id_user`, `nama`, `keluhan`, `merk_leptop`, `status`, `biaya_jasa`, `tanggal_datang`, `deleted_at`) VALUES
(1, 1, 'Zacky', 'Ganti Ban', 'Lenopo', 'selesai', 20000, '2026-04-18', NULL),
(2, 2, 'Ilham', 'ikan', 'ikan ', 'selesai', 100, '2026-04-23', '2026-04-19 15:52:04'),
(3, 4, 'Yandi ', 'Nambah Ram', 'Asus', 'selesai', 50000, '2026-04-20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `id` int NOT NULL,
  `id_customer` int DEFAULT NULL,
  `nama_pemesan` varchar(255) DEFAULT NULL,
  `id_barang` int DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `total_harga` int NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`id`, `id_customer`, `nama_pemesan`, `id_barang`, `jumlah`, `total_harga`, `deleted_at`) VALUES
(1, 1, NULL, 4, 1, 100000, NULL),
(2, 3, NULL, 5, 3, 90000, NULL),
(3, 3, NULL, 7, 1, 120000, NULL),
(6, NULL, 'Yandi Yamaha', 3, 1, 50000, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jenis_service`
--

CREATE TABLE `jenis_service` (
  `id` int NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `harga` int NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jenis_service`
--

INSERT INTO `jenis_service` (`id`, `jenis`, `harga`, `deleted_at`) VALUES
(1, 'Service Ringan', 100000, NULL),
(2, 'Service Berat', 200000, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `nama` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `role`, `email`, `password`) VALUES
(1, 'Zacky', 'pelanggan', 'zacky@123', '$2y$12$0ptF1/4PA4gv5gC5MlPNxusNcBJvTtAZSCVlegyl8KQw9KIOtEKye'),
(2, 'Ilham Zacky', 'admin', 'ham@123', '$2y$12$5D0wOpmDzDKdcNjWc/z3SumEmuueCe135951AC9Ru.OrdHsriMslq'),
(3, 'Muhamad', 'teknisi', 'mad@123', '$2y$12$4FnBIcFn881FBqAEqniGgeicDNFDXvxsrhJ8SdW/4W.Ms4SMq65NW'),
(4, 'Yandi Yamaha', 'pelanggan', 'ndi@123', '$2y$12$Y6y1fRSQhigovrIWaxXAxuBr6aH7C/XfbGfyJZGIeWg7Q42Bu47rK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_barang` (`id_barang`),
  ADD KEY `id_customer` (`id_customer`);

--
-- Indexes for table `jenis_service`
--
ALTER TABLE `jenis_service`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jenis_service`
--
ALTER TABLE `jenis_service`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer`
--
ALTER TABLE `customer`
  ADD CONSTRAINT `customer_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `invoice_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `invoice_ibfk_3` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
