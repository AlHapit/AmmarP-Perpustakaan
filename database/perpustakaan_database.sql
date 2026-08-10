-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 10, 2026 at 04:22 PM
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
-- Database: `perpustakaan_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `ID` int(11) NOT NULL,
  `NIS` varchar(20) NOT NULL,
  `NAMA` varchar(100) NOT NULL,
  `KELAS` varchar(20) NOT NULL,
  `JENIS_KELAMIN` enum('L','P') NOT NULL,
  `ALAMAT` text NOT NULL,
  `NO_HP` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`ID`, `NIS`, `NAMA`, `KELAS`, `JENIS_KELAMIN`, `ALAMAT`, `NO_HP`) VALUES
(2, '242510403', 'Ammar Al Hafizd', 'XII PPLG 3', '', 'Bekasi', '085185324332');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `ID` int(11) NOT NULL,
  `ID_KATEGORI` int(11) NOT NULL,
  `KODE_BUKU` varchar(20) NOT NULL,
  `JUDUL` varchar(150) NOT NULL,
  `PENGARANG` varchar(100) NOT NULL,
  `PENERBIT` varchar(100) NOT NULL,
  `TAHUN_TERBIT` year(4) NOT NULL,
  `STOK` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`ID`, `ID_KATEGORI`, `KODE_BUKU`, `JUDUL`, `PENGARANG`, `PENERBIT`, `TAHUN_TERBIT`, `STOK`) VALUES
(3, 2, 'AA01', 'PPKN', 'Budi', 'Budi', '2026', 1),
(4, 3, 'AA02', 'SCI FI', 'Michael Jordan', 'Michael', '2025', 2);

-- --------------------------------------------------------

--
-- Table structure for table `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `ID` int(11) NOT NULL,
  `ID_PEMINJAMAN` int(11) NOT NULL,
  `ID_BUKU` int(11) NOT NULL,
  `JUMLAH` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_peminjaman`
--

INSERT INTO `detail_peminjaman` (`ID`, `ID_PEMINJAMAN`, `ID_BUKU`, `JUMLAH`) VALUES
(4, 10, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `ID` int(11) NOT NULL,
  `NAMA_KATEGORI` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`ID`, `NAMA_KATEGORI`) VALUES
(1, 'Teknologi'),
(2, 'Pendidikan'),
(3, 'Fiksi'),
(4, 'Non Fiksi'),
(5, 'Sejarah'),
(6, 'Agama'),
(7, 'Komik'),
(8, 'Novel'),
(9, 'Kesehatan'),
(10, 'Pemrograman');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `ID` int(11) NOT NULL,
  `ID_ANGGOTA` int(11) NOT NULL,
  `ID_USER` int(11) NOT NULL,
  `TGL_PINJAM` date NOT NULL,
  `TGL_KEMBALI` date NOT NULL,
  `STATUS` enum('Dipinjam','Dikembalikan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`ID`, `ID_ANGGOTA`, `ID_USER`, `TGL_PINJAM`, `TGL_KEMBALI`, `STATUS`) VALUES
(10, 2, 6, '2026-08-10', '2026-08-11', 'Dikembalikan');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `ID` int(11) NOT NULL,
  `NAMA` varchar(100) NOT NULL,
  `USERNAME` varchar(50) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `ROLE` enum('admin','petugas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID`, `NAMA`, `USERNAME`, `PASSWORD`, `ROLE`) VALUES
(1, 'Ammar Al Hafidz', 'Ammar', '2093e245fbe93dad5fff155f253813b0', 'admin'),
(2, 'AdminUtama', 'Admin', '2093e245fbe93dad5fff155f253813b0', 'admin'),
(6, 'Ammar Al Hafidz', 'Amr', '2093e245fbe93dad5fff155f253813b0', 'petugas');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `fk_buku_kategori` (`ID_KATEGORI`);

--
-- Indexes for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `fk_detail_peminjaman` (`ID_PEMINJAMAN`),
  ADD KEY `fk_detail_buku` (`ID_BUKU`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `fk_peminjaman_anggota` (`ID_ANGGOTA`),
  ADD KEY `fk_peminjaman_user` (`ID_USER`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`ID_KATEGORI`) REFERENCES `kategori` (`ID`);

--
-- Constraints for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `fk_detail_buku` FOREIGN KEY (`ID_BUKU`) REFERENCES `buku` (`ID`),
  ADD CONSTRAINT `fk_detail_peminjaman` FOREIGN KEY (`ID_PEMINJAMAN`) REFERENCES `peminjaman` (`ID`);

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `fk_peminjaman_anggota` FOREIGN KEY (`ID_ANGGOTA`) REFERENCES `anggota` (`ID`),
  ADD CONSTRAINT `fk_peminjaman_user` FOREIGN KEY (`ID_USER`) REFERENCES `users` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
