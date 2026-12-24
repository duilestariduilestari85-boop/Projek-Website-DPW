-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 24, 2026 at 04:56 AM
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
-- Database: `tebu_segar`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `harga`, `stok`, `deskripsi`, `gambar`) VALUES
(1, 'Es Tebu Kecil Dingin', 'kecil', 2000, 0, 'Minuman sari tebu ukuran kecil yang disajikan dingin.', 'images/es_tebu_kecil_dingin.jpeg'),
(2, 'Es Tebu Kecil Biasa', 'kecil', 2000, 0, 'Ukuran kecil untuk menikmati sari tebu dengan praktis.', 'images/es_tebu_kecil_biasa.jpeg'),
(3, 'Es Tebu Sedang Dingin', 'sedang', 5000, 0, 'Ukuran sedang dengan sajian dingin yang menyegarkan.', 'images/es_tebu_sedang_dingin.jpeg'),
(4, 'Es Tebu Sedang Biasa', 'sedang', 5000, 0, 'Pilihan ukuran sedang untuk dinikmati kapan saja.', 'images/es_tebu_sedang_biasa.jpeg'),
(5, 'Es Tebu Besar Biasa', 'besar', 10000, 0, 'Pilihan ukuran besar untuk porsi yang lebih banyak.', 'images/es_tebu_besar_biasa.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
