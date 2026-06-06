-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 06, 2026 at 10:37 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_koscare`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_tambah_keluhan` (IN `p_id_penghuni` INT, IN `p_isi` TEXT)   BEGIN
    INSERT INTO keluhan(id_penghuni, isi_keluhan, tanggal_keluhan, status)
    VALUES (p_id_penghuni, p_isi, NOW(), 'Belum Ditangani');
END$$

--
-- Functions
--
CREATE DEFINER=`root`@`localhost` FUNCTION `cek_status_pembayaran` (`status_p` VARCHAR(20)) RETURNS VARCHAR(50) CHARSET utf8mb4 DETERMINISTIC BEGIN
    IF status_p = 'Diterima' THEN
        RETURN 'Pembayaran Valid';
    ELSEIF status_p = 'Menunggu' THEN
        RETURN 'Menunggu Verifikasi';
    ELSE
        RETURN 'Pembayaran Ditolak';
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `hitung_total_tagihan` (`jumlah` DECIMAL(10,2), `denda` DECIMAL(10,2)) RETURNS DECIMAL(10,2) DETERMINISTIC BEGIN
    RETURN jumlah + denda;
END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `status_keluhan` (`status_k` VARCHAR(50)) RETURNS VARCHAR(30) CHARSET utf8mb4 DETERMINISTIC BEGIN
    IF status_k = 'Selesai' THEN
        RETURN 'Sudah Ditangani';
    ELSE
        RETURN 'Masih Diproses';
    END IF;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id_kamar` int NOT NULL,
  `nomor_kamar` varchar(10) NOT NULL,
  `tipe_kamar` varchar(50) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `status` enum('Kosong','Terisi') DEFAULT 'Kosong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id_kamar`, `nomor_kamar`, `tipe_kamar`, `harga`, `status`) VALUES
(4, 'A-01', 'Standar', '750000.00', 'Kosong'),
(5, 'A-02', 'VIP', '900000.00', 'Terisi'),
(6, 'A-03', 'Standar', '750000.00', 'Terisi'),
(7, 'A-04', 'VIP', '900000.00', 'Terisi'),
(8, 'A-05', 'VIP', '950000.00', 'Kosong'),
(9, 'A-06', 'Standar', '900000.00', 'Kosong');

-- --------------------------------------------------------

--
-- Table structure for table `kamar_harga`
--

CREATE TABLE `kamar_harga` (
  `id_kamar` int NOT NULL DEFAULT '0',
  `harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kamar_harga`
--

INSERT INTO `kamar_harga` (`id_kamar`, `harga`) VALUES
(4, '750000.00'),
(5, '900000.00'),
(6, '750000.00'),
(7, '900000.00'),
(8, '950000.00'),
(9, '900000.00');

-- --------------------------------------------------------

--
-- Table structure for table `kamar_info`
--

CREATE TABLE `kamar_info` (
  `id_kamar` int NOT NULL DEFAULT '0',
  `nomor_kamar` varchar(10) NOT NULL,
  `tipe_kamar` varchar(50) NOT NULL,
  `status` enum('Kosong','Terisi') DEFAULT 'Kosong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kamar_info`
--

INSERT INTO `kamar_info` (`id_kamar`, `nomor_kamar`, `tipe_kamar`, `status`) VALUES
(4, 'A-01', 'Standar', 'Terisi'),
(5, 'A-02', 'VIP', 'Terisi'),
(6, 'A-03', 'Standar', 'Kosong'),
(7, 'A-04', 'VIP', 'Terisi'),
(8, 'A-05', 'VIP', 'Kosong'),
(9, 'A-06', 'Standar', 'Kosong');

-- --------------------------------------------------------

--
-- Table structure for table `keluhan`
--

CREATE TABLE `keluhan` (
  `id_keluhan` int NOT NULL,
  `id_penghuni` int NOT NULL,
  `isi_keluhan` text NOT NULL,
  `tanggal_keluhan` date NOT NULL,
  `status` varchar(20) DEFAULT 'Belum Ditangani'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `keluhan`
--

INSERT INTO `keluhan` (`id_keluhan`, `id_penghuni`, `isi_keluhan`, `tanggal_keluhan`, `status`) VALUES
(1, 4, 'AC Tidak Dingin\r\n', '2026-06-04', 'Selesai'),
(3, 5, 'Lampu Kamar Mati', '2026-06-05', 'Selesai'),
(4, 5, 'Keran Air Bocor', '2026-06-05', 'Diproses'),
(5, 4, 'Wifi sering putus', '2026-06-05', 'Belum Ditangani'),
(7, 11, 'AC di kamar panas dan sering berbunyi.', '2026-06-05', 'Belum Ditangani');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_tagihan` int NOT NULL,
  `bukti_pembayaran` varchar(255) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `status_verifikasi` enum('Menunggu','Diterima','Ditolak') DEFAULT 'Menunggu',
  `metode_pembayaran` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_tagihan`, `bukti_pembayaran`, `tanggal_bayar`, `status_verifikasi`, `metode_pembayaran`) VALUES
(1, 1, 'bukti.png', '2026-06-04', 'Diterima', 'Transfer Bank'),
(2, 2, 'assets/bukti/6a21dcff82b52.png', '2026-06-04', 'Diterima', NULL),
(5, 7, 'assets/bukti/6a22be9b684b8.png', '2026-06-05', 'Menunggu', NULL);

--
-- Triggers `pembayaran`
--
DELIMITER $$
CREATE TRIGGER `trg_tagihan_lunas` AFTER UPDATE ON `pembayaran` FOR EACH ROW BEGIN

    IF NEW.status_verifikasi = 'Diterima'
       AND OLD.status_verifikasi <> 'Diterima' THEN

        UPDATE tagihan
        SET status = 'Lunas'
        WHERE id_tagihan = NEW.id_tagihan;

    END IF;

END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `penghuni`
--

CREATE TABLE `penghuni` (
  `id_penghuni` int NOT NULL,
  `user_id` int NOT NULL,
  `id_kamar` int NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `tanggal_keluar` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penghuni`
--

INSERT INTO `penghuni` (`id_penghuni`, `user_id`, `id_kamar`, `tanggal_masuk`, `tanggal_keluar`) VALUES
(4, 5, 5, '2026-06-04', NULL),
(5, 6, 7, '2026-06-04', NULL),
(11, 9, 6, '2026-06-05', NULL);

--
-- Triggers `penghuni`
--
DELIMITER $$
CREATE TRIGGER `trg_kamar_kosong` AFTER DELETE ON `penghuni` FOR EACH ROW BEGIN
    UPDATE kamar
    SET status = 'Kosong'
    WHERE id_kamar = OLD.id_kamar;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_kamar_terisi` AFTER INSERT ON `penghuni` FOR EACH ROW BEGIN
    UPDATE kamar
    SET status = 'Terisi'
    WHERE id_kamar = NEW.id_kamar;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id_pengumuman` int NOT NULL,
  `judul` varchar(100) NOT NULL,
  `isi_pengumuman` text NOT NULL,
  `tanggal_post` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul`, `isi_pengumuman`, `tanggal_post`) VALUES
(5, 'Perbaikan Instalasi Air', 'Akan dilakukan perbaikan instalasi air pada tanggal 5 juni 2026.', '2026-06-04'),
(6, 'Pembayaran Tepat Waktu', 'Harap melakukan pembayaran sebelum tanggal 1 setiap bulannya.', '2026-06-05');

-- --------------------------------------------------------

--
-- Table structure for table `tagihan`
--

CREATE TABLE `tagihan` (
  `id_tagihan` int NOT NULL,
  `id_penghuni` int NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `tahun` year NOT NULL,
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `denda` decimal(10,2) DEFAULT '0.00',
  `status` enum('Belum Lunas','Lunas') DEFAULT 'Belum Lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tagihan`
--

INSERT INTO `tagihan` (`id_tagihan`, `id_penghuni`, `bulan`, `tahun`, `tanggal_jatuh_tempo`, `jumlah`, `denda`, `status`) VALUES
(1, 4, 'June', 2026, NULL, '900000.00', '0.00', 'Lunas'),
(2, 5, 'June', 2026, NULL, '900000.00', '0.00', 'Lunas'),
(7, 11, 'June', 2026, NULL, '750000.00', '0.00', 'Lunas');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `no_hp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `no_hp`) VALUES
(2, 'admin', 'admin@gmail.com', '$2y$10$ETXhgQ49HUpJLToM.RKgV.T6hzKUfqf.gaqLScjyl/410EWY5HZ4e', 'admin', '2026-06-03 02:17:48', NULL),
(4, 'ayu', 'fortuna@gmail.com', '$2y$10$BsjARw5bdCB2XIU3jjUIF.uWEp7KGzzsQGLnGSe2shwlDXQo.bTKW', 'user', '2026-06-03 19:56:52', '082289620644'),
(5, 'fortuna', 'fortun@gmail.com', '$2y$10$6uBSlNaAWkxVIdDbZwy2Oe6.0qE9jHdoTAsB0Xb7i3yVdUi7WJ9GS', 'user', '2026-06-03 20:53:13', '085396560027'),
(6, 'ayuuu', 'ayuu@gmail.com', '$2y$10$W6vSrfjq6T2vSp3VfcSYI.nmOCQ6fSg/hqCo4LBPu7qc.ZjojiXqq', 'user', '2026-06-04 16:16:09', '082275302975'),
(7, 'ayuftn', 'fortunaa@gmail.com', '$2y$10$AOc6EPYQPgvFAWf2bxia8e522MZARrdztq/8/8rFzqMll8emfGs2y', 'user', '2026-06-04 21:26:05', '081357209744'),
(9, 'Wiyanda', 'user@gmail.com', '$2y$10$M2fmjOMj8ELCKtUiRPok7e53aK6.kdf0c5i5DC/BxY/mLaRk9rimi', 'user', '2026-06-05 11:58:51', '08122244798');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_penghuni_kamar`
-- (See below for the actual view)
--
CREATE TABLE `view_penghuni_kamar` (
`username` varchar(100)
,`email` varchar(150)
,`nomor_kamar` varchar(10)
,`tanggal_masuk` date
);

-- --------------------------------------------------------

--
-- Structure for view `view_penghuni_kamar`
--
DROP TABLE IF EXISTS `view_penghuni_kamar`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_penghuni_kamar`  AS SELECT `u`.`username` AS `username`, `u`.`email` AS `email`, `k`.`nomor_kamar` AS `nomor_kamar`, `p`.`tanggal_masuk` AS `tanggal_masuk` FROM ((`penghuni` `p` join `users` `u` on((`p`.`user_id` = `u`.`id`))) join `kamar` `k` on((`p`.`id_kamar` = `k`.`id_kamar`)))  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id_kamar`),
  ADD UNIQUE KEY `nomor_kamar` (`nomor_kamar`);

--
-- Indexes for table `keluhan`
--
ALTER TABLE `keluhan`
  ADD PRIMARY KEY (`id_keluhan`),
  ADD KEY `fk_keluhan_penghuni` (`id_penghuni`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_pembayaran_tagihan` (`id_tagihan`);

--
-- Indexes for table `penghuni`
--
ALTER TABLE `penghuni`
  ADD PRIMARY KEY (`id_penghuni`),
  ADD KEY `fk_penghuni_user` (`user_id`),
  ADD KEY `fk_penghuni_kamar` (`id_kamar`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`);

--
-- Indexes for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`id_tagihan`),
  ADD KEY `fk_tagihan_penghuni` (`id_penghuni`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id_kamar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `keluhan`
--
ALTER TABLE `keluhan`
  MODIFY `id_keluhan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `penghuni`
--
ALTER TABLE `penghuni`
  MODIFY `id_penghuni` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id_pengumuman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `id_tagihan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keluhan`
--
ALTER TABLE `keluhan`
  ADD CONSTRAINT `fk_keluhan_penghuni` FOREIGN KEY (`id_penghuni`) REFERENCES `penghuni` (`id_penghuni`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_tagihan` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE CASCADE;

--
-- Constraints for table `penghuni`
--
ALTER TABLE `penghuni`
  ADD CONSTRAINT `fk_penghuni_kamar` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_penghuni_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `fk_tagihan_penghuni` FOREIGN KEY (`id_penghuni`) REFERENCES `penghuni` (`id_penghuni`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
