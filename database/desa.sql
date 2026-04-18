-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 26, 2025 at 02:13 PM
-- Server version: 8.0.30
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `desa`
--

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_berita`
--

CREATE TABLE `tbl_berita` (
  `id_berita` int NOT NULL,
  `judul_berita` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `gambar_berita` varchar(255) DEFAULT NULL,
  `tgl_berita` date NOT NULL,
  `jam_berita` time NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_berita`
--

INSERT INTO `tbl_berita` (`id_berita`, `judul_berita`, `konten`, `gambar_berita`, `tgl_berita`, `jam_berita`, `created_at`) VALUES
(2, 'MUSDES RKPDES', 'Musyawarah Rencana Kegiatan Pokok Desa', '1738720981_e67b6c6391b0a4e05517.jpg', '2025-02-06', '12:57:09', '2025-02-04 19:03:01'),
(3, 'Penerimaan BLT Lansia', '<p>Kegiatan penerimaan bantuan langsung tunai kepada para lansia dan kurang mampu.</p>', '1739501108_668f07b4aa45a7d029d3.jpg', '2025-02-14', '02:45:08', '2025-02-13 19:45:08');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kontak`
--

CREATE TABLE `tbl_kontak` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_kontak`
--

INSERT INTO `tbl_kontak` (`id`, `nama`, `email`, `subject`, `pesan`, `created_at`, `gambar`) VALUES
(6, 'cacuww', 'u@gmail.com', 'Drainase', 'jalan menuju plabuhan ju\'aji perlu drainase pada bagian samping jalan satunya karena sudah merusak aspal, segera ditindak lanjut!', '2025-02-12 02:19:02', '1739326742_7396a7aad97af5f461ea.jpeg'),
(8, 'Febriyansyah', 'riyan@gmail.com', 'Pelayanan', 'Pelayanan yang ramah, mementingkan keperluan masyarakat, fasilitas kantor desa yang memadai, kenyamanan masyarakat yang diutamakan.', '2025-02-14 02:37:22', '1739500642_17673c4c12b6f477b586.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_penduduk`
--

CREATE TABLE `tbl_penduduk` (
  `id` int NOT NULL,
  `nama_dusun` varchar(100) NOT NULL,
  `kepala_dusun` varchar(100) NOT NULL,
  `laki_laki` int NOT NULL DEFAULT '0',
  `perempuan` int NOT NULL DEFAULT '0',
  `jumlah_penduduk` int GENERATED ALWAYS AS ((`laki_laki` + `perempuan`)) STORED,
  `warna` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_penduduk`
--

INSERT INTO `tbl_penduduk` (`id`, `nama_dusun`, `kepala_dusun`, `laki_laki`, `perempuan`, `warna`) VALUES
(1, 'Pangloros', 'Rini Asnawati', 294, 317, ''),
(2, 'Pangdagang', 'Abdullah', 175, 182, ''),
(3, 'Somor Alem 1', 'Markasan', 259, 308, ''),
(4, 'Somor Alem 2', 'Morahman', 142, 179, ''),
(5, 'Saro\'an Laok', 'Moh. Dasuki', 280, 341, ''),
(6, 'Saro\'an Daya', 'Sugiyono', 178, 213, ''),
(7, 'Gapurana Daya', 'Angkasa Wiryo', 347, 486, ''),
(8, 'Gapurana Laok', 'Nuril', 192, 239, ''),
(9, 'Baringinan', 'Moh. Hasyim', 262, 355, ''),
(10, 'Jubluk Barat', 'Nur Hasanah', 258, 314, ''),
(11, 'Jubluk Timur', 'Kholilur Rahman', 406, 353, ''),
(12, 'Taroman', 'Moh. Ilyas', 364, 427, ''),
(13, 'Palasa', 'Hendiwarto', 396, 485, ''),
(14, 'Bunis', 'Moh. Wasil', 304, 417, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_petadasar`
--

CREATE TABLE `tbl_petadasar` (
  `id` int NOT NULL,
  `nama_kampung` varchar(255) NOT NULL,
  `coordinat_wilayah` varchar(255) NOT NULL,
  `zoom_view` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_petadasar`
--

INSERT INTO `tbl_petadasar` (`id`, `nama_kampung`, `coordinat_wilayah`, `zoom_view`) VALUES
(1, 'Kampung Contoh', '-6.200000,106.816666', 13);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_struktur`
--

CREATE TABLE `tbl_struktur` (
  `id_struktur` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_struktur`
--

INSERT INTO `tbl_struktur` (`id_struktur`, `nama`, `jabatan`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Andi Warto S.,Sos.,MM.', 'Kepala Desa', '1738847195_f4a10efa5360ae4a8716.jpg', '2025-02-06 05:27:46', '2025-02-06 13:06:35'),
(3, 'A. Zaihan Ramdani S. E.', 'Sekretaris Desa', '1739334008_322043d77f3855b71b40.jpg', '2025-02-06 06:05:16', '2025-02-12 04:20:08'),
(4, 'Awar', 'Kaur Kasi Pemerintahan', '1739335538_47ba60e8b686b631c6c8.jpg', '2025-02-12 04:02:42', '2025-02-12 04:45:38'),
(5, 'Nur Fitri Kabariyah', 'Kaur Kasi Pelayanan', '1739335437_8289c049087010b4f8cc.jpg', '2025-02-12 04:02:42', '2025-02-12 04:43:57'),
(6, 'Febriyansyah', 'Kaur Kasri Kesra', '1739334070_3cdd8b67ed8c0c2702dc.jpg', '2025-02-12 04:18:36', '2025-02-12 04:21:10'),
(7, 'Kaur Umum', 'ABD. Hamid', '1739334201_c588bc7a6b2f5e54cbf3.jpg', '2025-02-12 04:18:36', '2025-02-12 04:23:21'),
(8, 'Insan Nauval A.', 'Kaur Perencanaan Program', '1739334225_7d7702da6d698ef6ee3b.jpg', '2025-02-12 04:18:36', '2025-02-12 04:23:45'),
(9, 'Halifatul Ikma, S. Pd.', 'Kaur Keuangan', '1739334258_a475b6256786e7a721ce.jpg', '2025-02-12 04:18:36', '2025-02-12 04:24:18');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('1') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '1 = Admin',
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'default.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `username`, `password`, `level`, `nama`, `gambar`, `created_at`) VALUES
(2, 'admin', '$2y$10$Ke/22xS5QpRF/a.DAbarW.IRUoLrpYy5jcoCM8dV2WD1jwvAtNcaW', '1', 'febriyansyah', '1738855868_2d121e9b548df7823e5a.jpg', '2025-01-29 06:35:00'),
(5, 'admin2', '$2y$10$Cw4wWSsXU.9LeGgQBwRSgOmEuMR.o/z.Zbzre1Y2Cg2.h1AXbk/1.', '1', 'Khalisatun Nisa\'', '1738855830_f45197e1501e7a8b993f.jpg', '2025-02-06 15:17:31');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_wilayah`
--

CREATE TABLE `tbl_wilayah` (
  `id_wilayah` int NOT NULL,
  `nama_wilayah` varchar(255) NOT NULL,
  `deskripsi` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_berita`
--
ALTER TABLE `tbl_berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `tbl_kontak`
--
ALTER TABLE `tbl_kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_penduduk`
--
ALTER TABLE `tbl_penduduk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_petadasar`
--
ALTER TABLE `tbl_petadasar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_struktur`
--
ALTER TABLE `tbl_struktur`
  ADD PRIMARY KEY (`id_struktur`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tbl_wilayah`
--
ALTER TABLE `tbl_wilayah`
  ADD PRIMARY KEY (`id_wilayah`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_berita`
--
ALTER TABLE `tbl_berita`
  MODIFY `id_berita` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_kontak`
--
ALTER TABLE `tbl_kontak`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_penduduk`
--
ALTER TABLE `tbl_penduduk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_petadasar`
--
ALTER TABLE `tbl_petadasar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_struktur`
--
ALTER TABLE `tbl_struktur`
  MODIFY `id_struktur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_wilayah`
--
ALTER TABLE `tbl_wilayah`
  MODIFY `id_wilayah` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
