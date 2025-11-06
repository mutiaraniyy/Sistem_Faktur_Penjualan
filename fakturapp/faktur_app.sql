-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2025 at 12:52 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `faktur_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id_customer` int(11) NOT NULL,
  `nama_customer` varchar(150) NOT NULL,
  `perusahaan_cust` varchar(150) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id_customer`, `nama_customer`, `perusahaan_cust`, `alamat`) VALUES
(1, 'Budi Santoso', 'PT Sinar Makmur', 'Jl. Merdeka 10, Jakarta'),
(2, 'Siti Aminah', 'CV Maju Jaya', 'Jl. Sudirman 45, Bandung'),
(3, 'Tono', 'UD Prima', 'Jl. Kebon Jeruk 8, Surabaya'),
(4, 'Rina Erlina', 'PT Global Niaga', 'Jl. Ahmad Yani 12, Semarang'),
(6, 'Rani', 'PT EDUTECH', 'Jl. Soekarno, Jakarta'),
(7, 'ALBANI', 'PT Pamulang', 'Jl. Tangerang');

-- --------------------------------------------------------

--
-- Table structure for table `detail_faktur`
--

CREATE TABLE `detail_faktur` (
  `id_detail` int(11) NOT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `no_faktur` varchar(50) DEFAULT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(14,2) GENERATED ALWAYS AS (`qty` * `price`) VIRTUAL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_faktur`
--

INSERT INTO `detail_faktur` (`id_detail`, `id_produk`, `no_faktur`, `qty`, `price`) VALUES
(23, 1, 'INV690c506489a69', 10, 10000000.00),
(25, 3, 'INV690c51f2c4a9d', 20, 75000.00),
(26, 1, 'INV690c630666580', 1, 10000000.00),
(27, 1, 'INV690c6375c2020', 8, 10000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `faktur`
--

CREATE TABLE `faktur` (
  `no_faktur` varchar(50) NOT NULL,
  `tgl_faktur` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `metode_bayar` varchar(50) DEFAULT NULL,
  `ppn` decimal(5,2) DEFAULT 0.00,
  `dp` decimal(12,2) DEFAULT 0.00,
  `grand_total` decimal(14,2) DEFAULT 0.00,
  `user_created` varchar(100) DEFAULT NULL,
  `id_customer` int(11) DEFAULT NULL,
  `id_perusahaan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faktur`
--

INSERT INTO `faktur` (`no_faktur`, `tgl_faktur`, `due_date`, `metode_bayar`, `ppn`, `dp`, `grand_total`, `user_created`, `id_customer`, `id_perusahaan`) VALUES
('INV690c506489a69', '2025-11-03', '2025-11-12', 'Tunai', 11.00, 0.00, 111000000.00, 'Array', 4, 1),
('INV690c51f2c4a9d', '2025-11-01', '2025-11-05', 'Transfer BCA', 11.00, 0.00, 1665000.00, 'Array', 2, 4),
('INV690c630666580', '2025-11-06', '2025-11-07', 'Tunai', 11.00, 0.00, 11100000.00, 'Array', 7, 8),
('INV690c6375c2020', '2025-11-06', '2025-11-07', 'Tunai', 11.00, 0.00, 88800000.00, 'Array', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `perusahaan`
--

CREATE TABLE `perusahaan` (
  `id_perusahaan` int(11) NOT NULL,
  `nama_perusahaan` varchar(150) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_telp` varchar(50) DEFAULT NULL,
  `tax_rate` decimal(5,2) DEFAULT 0.10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perusahaan`
--

INSERT INTO `perusahaan` (`id_perusahaan`, `nama_perusahaan`, `alamat`, `no_telp`, `tax_rate`) VALUES
(1, 'PT Sinar Makmur', 'Jl. Merdeka 10, Jakarta', '021-111111', 11.00),
(2, 'CV Maju Jaya', 'Jl. Sudirman 22, Bandung', '022-222222', 11.00),
(3, 'UD Prima', 'Jl. Kebon Jeruk 5, Surabaya', '031-333333', 11.00),
(4, 'PT Global Niaga', 'Jl. Ahmad Yani 10, Semarang', '024-444444', 11.00),
(5, 'CV Anugrah', 'Jl. Panglima 3, Medan', '061-555555', 11.00),
(6, 'PT Edutech', 'Jl. Soekarno 2, Jakarta', '021-533-643', 11.00),
(8, 'PT Pamulang', 'Jl. Buaran, Tangerang', '021-033-045', 11.00);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `jenis` varchar(50) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `price`, `jenis`, `stock`) VALUES
(1, 'Komputer', 10000000.00, 'Elektronik', 60),
(2, 'Handphone Samsung A56 5G', 6000000.00, 'Elektronik', 196),
(3, 'Mouse USB', 75000.00, 'Elektronik', 80),
(4, 'Keyboard Mechanical', 450000.00, 'Elektronik', 15),
(5, 'Laptop Lenovo ', 7000000.00, 'Elektronik', 26),
(6, 'Hp', 7000000.00, 'Elektrotik', 20);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `nama`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'Administrator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id_customer`);

--
-- Indexes for table `detail_faktur`
--
ALTER TABLE `detail_faktur`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `no_faktur` (`no_faktur`);

--
-- Indexes for table `faktur`
--
ALTER TABLE `faktur`
  ADD PRIMARY KEY (`no_faktur`),
  ADD KEY `id_customer` (`id_customer`),
  ADD KEY `id_perusahaan` (`id_perusahaan`);

--
-- Indexes for table `perusahaan`
--
ALTER TABLE `perusahaan`
  ADD PRIMARY KEY (`id_perusahaan`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `detail_faktur`
--
ALTER TABLE `detail_faktur`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `perusahaan`
--
ALTER TABLE `perusahaan`
  MODIFY `id_perusahaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_faktur`
--
ALTER TABLE `detail_faktur`
  ADD CONSTRAINT `detail_faktur_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_faktur_ibfk_2` FOREIGN KEY (`no_faktur`) REFERENCES `faktur` (`no_faktur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `faktur`
--
ALTER TABLE `faktur`
  ADD CONSTRAINT `faktur_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id_customer`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `faktur_ibfk_2` FOREIGN KEY (`id_perusahaan`) REFERENCES `perusahaan` (`id_perusahaan`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
