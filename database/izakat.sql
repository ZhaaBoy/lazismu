-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 30, 2023 at 08:46 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `izakat`
--

-- --------------------------------------------------------

--
-- Table structure for table `amil`
--

CREATE TABLE `amil` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `level` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `amil`
--

INSERT INTO `amil` (`id`, `username`, `password`, `email`, `level`) VALUES
(1, 'Lazismu', 'd033e22ae348aeb5660fc2140aec35850c4da997', 'admin@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id_artikel` int(11) NOT NULL,
  `judul_artikel` varchar(100) NOT NULL,
  `isi_artikel` text NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `nama_mustahiq` varchar(100) NOT NULL,
  `nama_penginput` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id_artikel`, `judul_artikel`, `isi_artikel`, `gambar`, `nama_mustahiq`, `nama_penginput`) VALUES
(1, 'Gerakan Jumat Berkah', '<p>Gerakan Jumat Berkah merupakan program rutin LazisMu - Kota Tngerang melalui yang dilaksanakan setiap Hari Jumat Seminggu Sekali</p>', '../img/artikel/jumat.jpg', 'Muhammad', 'Lazismu'),
(2, 'SAntunan Yayasan Bunda', '<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eaque hic asperiores tempora velit explicabo, magni. Ab voluptate incidunt, ducimus alias quibusdam dolorum a hic omnis. Facere deleniti, assumenda voluptates eligendi.</p>', '../img/artikel/girl.jpg', 'Rian', 'Lazismu'),
(3, 'Sedekah Seragam Untuk Yarim', '<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatibus autem consequuntur adipisci excepturi quidem doloremque iusto odit, cumque voluptatum id. Dolores beatae quo vitae ipsum enim alias incidunt doloribus dolor!</p>', '../img/artikel/satu.png', 'Muhammad', 'Lazismu');

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `idbanner` int(11) NOT NULL,
  `banner` varchar(50) NOT NULL,
  `link` text NOT NULL,
  `keterangan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`idbanner`, `banner`, `link`, `keterangan`) VALUES
(1, 'img/banner/girl.jpg', '', ''),
(2, 'img/banner/jumat.jpg', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `komentar_artikel`
--

CREATE TABLE `komentar_artikel` (
  `id` int(11) NOT NULL,
  `id_artikel` int(11) NOT NULL,
  `nama_muzakki` varchar(50) NOT NULL,
  `isi_komentar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `komentar_artikel`
--

INSERT INTO `komentar_artikel` (`id`, `id_artikel`, `nama_muzakki`, `isi_komentar`) VALUES
(11, 16, '', '<p>dfdfdfdfd</p>');

-- --------------------------------------------------------

--
-- Table structure for table `mustahiq`
--

CREATE TABLE `mustahiq` (
  `id` int(11) NOT NULL,
  `nama_penerima` varchar(100) NOT NULL,
  `nama_yayasan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `jumlah_zakat` int(100) NOT NULL,
  `tgl_penyaluran` date NOT NULL,
  `nama_amil` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mustahiq`
--

INSERT INTO `mustahiq` (`id`, `nama_penerima`, `nama_yayasan`, `alamat`, `jumlah_zakat`, `tgl_penyaluran`, `nama_amil`) VALUES
(1, 'rian', 'Yayasan Bunda', 'Tangerang', 2000000, '2023-09-29', 'Lazismu'),
(2, 'Yayasan Yatim Ibnu SAbil', 'Yayasan Yatim Ibnu SAbil', 'Jl Sudirman - Tangerang', 2500000, '2023-09-29', 'Lazismu');

-- --------------------------------------------------------

--
-- Table structure for table `muzakki`
--

CREATE TABLE `muzakki` (
  `id_user` int(11) NOT NULL,
  `foto_profil` varchar(100) NOT NULL,
  `namalengkap` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_tlp` bigint(15) NOT NULL,
  `tgl_daftar` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `muzakki`
--

INSERT INTO `muzakki` (`id_user`, `foto_profil`, `namalengkap`, `email`, `password`, `alamat`, `no_tlp`, `tgl_daftar`) VALUES
(1, '', 'Rafsanjani', 'rafsa@gmail.com', '8d33d7b271c469d90d9bc63637d60fb68bbbc555', 'Perum Dasana', 81290595505, '2023-09-29');

-- --------------------------------------------------------

--
-- Table structure for table `pesan`
--

CREATE TABLE `pesan` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `balasan_admin` text NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `id_user` varchar(100) NOT NULL,
  `no_transaksi` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_transaksi` varchar(100) NOT NULL,
  `bukti_transfer` varchar(100) NOT NULL,
  `jumlah_bayar` varchar(100) NOT NULL,
  `nama_bank` varchar(70) NOT NULL,
  `no_rekening` int(25) NOT NULL,
  `atas_nama` varchar(50) NOT NULL,
  `rekening_bank_tujuan` varchar(70) NOT NULL,
  `jumlah_bayar_konfirmasi` int(100) NOT NULL,
  `tgl_bayar` date NOT NULL,
  `keterangan` text NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `id_user`, `no_transaksi`, `nama`, `jenis_transaksi`, `bukti_transfer`, `jumlah_bayar`, `nama_bank`, `no_rekening`, `atas_nama`, `rekening_bank_tujuan`, `jumlah_bayar_konfirmasi`, `tgl_bayar`, `keterangan`, `status`) VALUES
(1, '17', '2309290213521', 'Rafsanjani', 'Zakat Perdagangan', 'img/bukti_transfer/ebangking.jpg', '1250000', 'mandiri', 123456, 'rafsa', 'mandiri', 1250000, '2023-09-29', '', 2),
(2, '17', '23092902143624', 'Rafsanjani', 'Zakat Perdagangan', 'img/bukti_transfer/Bukti-Transfer-ATM.jpg', '5500000', 'bri', 123456, 'Rafsanjani', 'bri', 6750000, '2023-09-29', 'Alhamdulillah sudah saya transfer', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `amil`
--
ALTER TABLE `amil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`);

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id_artikel`);

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`idbanner`);

--
-- Indexes for table `komentar_artikel`
--
ALTER TABLE `komentar_artikel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mustahiq`
--
ALTER TABLE `mustahiq`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nama_penerima` (`nama_penerima`);

--
-- Indexes for table `muzakki`
--
ALTER TABLE `muzakki`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `namalengkap` (`namalengkap`);

--
-- Indexes for table `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `amil`
--
ALTER TABLE `amil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id_artikel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `idbanner` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `komentar_artikel`
--
ALTER TABLE `komentar_artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `mustahiq`
--
ALTER TABLE `mustahiq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `muzakki`
--
ALTER TABLE `muzakki`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
