-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Jan 2026 pada 18.32
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tambaraga`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama_lengkap`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahlazzikri Azamuddin', 'admin@tambaraga.id', '2025-11-15 15:02:21'),
(2, 'farras', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Farras Amar Zaim', 'farras@tambaraga.id', '2025-11-15 15:02:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat`
--

CREATE TABLE `chat` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `terapis_id` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `pengirim` enum('customer','terapis') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `chat`
--

INSERT INTO `chat` (`id`, `pesanan_id`, `customer_id`, `terapis_id`, `pesan`, `pengirim`, `created_at`) VALUES
(1, 10, 5, 4, 'hi', 'customer', '2026-01-19 17:31:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer`
--

CREATE TABLE `customer` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `telepon` varchar(20) NOT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customer`
--

INSERT INTO `customer` (`id`, `nama`, `email`, `password`, `telepon`, `alamat`, `latitude`, `longitude`, `created_at`) VALUES
(1, 'Sarah Maharani', 'sarah.m@email.com', NULL, '081298765432', 'Jl. Khatib Sulaiman No. 45, Padang', NULL, NULL, '2025-11-15 15:02:21'),
(2, 'Ahmad Rizki', 'ahmad.r@email.com', NULL, '081298765433', 'Jl. Hayam Wuruk No. 23, Padang', NULL, NULL, '2025-11-15 15:02:21'),
(3, 'Dewi Sartika', 'dewi.s@email.com', NULL, '081298765434', 'Jl. Diponegoro No. 67, Padang', NULL, NULL, '2025-11-15 15:02:21'),
(4, 'Budi Wijaya', 'budi.w@email.com', NULL, '081298765435', 'Jl. Imam Bonjol No. 89, Padang', NULL, NULL, '2025-11-15 15:02:21'),
(5, 'Wahyu', 'yuyu@gmail.com', '$2y$10$w/SMcSE8Iay07mcnVJVkZegaTWGGPybdvDDMZsctiA4.sumFcNq1C', '086483248326', 'Lubeg', NULL, NULL, '2026-01-06 09:37:41');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `dashboard_stats`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `dashboard_stats` (
`pesanan_hari_ini` bigint(21)
,`terapis_aktif` bigint(21)
,`pendapatan_bulan_ini` decimal(32,2)
,`rating_rata_rata` decimal(14,4)
);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_layanan`
--

CREATE TABLE `kategori_layanan` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `icon` varchar(10) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_layanan`
--

INSERT INTO `kategori_layanan` (`id`, `nama`, `icon`, `deskripsi`, `created_at`) VALUES
(1, 'Pijat Tradisional', '💆', 'Pijat rileksasi dan terapi oleh ahli berpengalaman', '2025-11-15 15:02:21'),
(2, 'Bekam', '🩺', 'Terapi bekam basah/kering sesuai standar kesehatan', '2025-11-15 15:02:21'),
(3, 'Akupuntur', '💉', 'Terapi akupuntur oleh praktisi tersertifikasi', '2025-11-15 15:02:21'),
(4, 'Guasha', '🪨', 'Terapi guasha untuk melancarkan peredaran darah', '2025-11-15 15:02:21'),
(5, 'Herbal', '🌿', 'Konsultasi dan produk herbal berkualitas', '2025-11-15 15:02:21'),
(6, 'Refleksi', '🦶', 'Pijat refleksi kaki untuk kesehatan optimal', '2025-11-15 15:02:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan_terapis`
--

CREATE TABLE `layanan_terapis` (
  `id` int(11) NOT NULL,
  `terapis_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `durasi` int(11) NOT NULL COMMENT 'dalam menit',
  `harga` decimal(10,2) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `layanan_terapis`
--

INSERT INTO `layanan_terapis` (`id`, `terapis_id`, `kategori_id`, `nama_layanan`, `durasi`, `harga`, `deskripsi`) VALUES
(1, 1, 1, 'Pijat Tradisional Full Body', 60, 75000.00, 'Pijat seluruh tubuh untuk relaksasi'),
(2, 1, 2, 'Bekam Basah', 45, 85000.00, 'Terapi bekam basah untuk mengeluarkan toksin'),
(3, 1, 6, 'Pijat Refleksi', 30, 50000.00, 'Pijat titik refleksi untuk kesehatan'),
(4, 2, 3, 'Akupuntur Tradisional', 45, 100000.00, 'Terapi akupuntur untuk berbagai keluhan'),
(5, 2, 3, 'Akupuntur + Bekam', 60, 150000.00, 'Kombinasi akupuntur dan bekam'),
(6, 3, 1, 'Pijat Tradisional', 60, 65000.00, 'Pijat tradisional untuk pegal-pegal'),
(7, 3, 1, 'Pijat Sport', 90, 95000.00, 'Pijat khusus atlet dan olahraga'),
(8, 3, 6, 'Refleksi Kaki', 30, 45000.00, 'Pijat refleksi khusus kaki'),
(9, 4, 6, 'Refleksi Full', 45, 60000.00, 'Refleksi seluruh titik tubuh'),
(10, 4, 4, 'Terapi Guasha', 30, 55000.00, 'Terapi guasha untuk melancarkan darah'),
(11, 5, 2, 'Bekam Kering', 30, 70000.00, 'Bekam kering tanpa sayatan'),
(12, 5, 5, 'Konsultasi Herbal', 30, 50000.00, 'Konsultasi kesehatan dengan herbal');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `kode_booking` varchar(20) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `terapis_id` int(11) NOT NULL,
  `layanan_id` int(11) NOT NULL,
  `tanggal_booking` date NOT NULL,
  `waktu_booking` time NOT NULL,
  `tipe_layanan` enum('home_service','ke_terapis') DEFAULT 'home_service',
  `alamat_layanan` text DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `harga_layanan` decimal(10,2) NOT NULL,
  `biaya_admin` decimal(10,2) DEFAULT 5000.00,
  `biaya_transport` decimal(10,2) DEFAULT 0.00,
  `total_bayar` decimal(10,2) NOT NULL,
  `status_pesanan` enum('menunggu','dikonfirmasi','proses','selesai','dibatalkan') DEFAULT 'menunggu',
  `status_pembayaran` enum('belum_bayar','sudah_bayar') DEFAULT 'belum_bayar',
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `tanggal_pembayaran` datetime DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `rating_customer` int(11) DEFAULT NULL,
  `review_customer` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `kode_booking`, `customer_id`, `terapis_id`, `layanan_id`, `tanggal_booking`, `waktu_booking`, `tipe_layanan`, `alamat_layanan`, `latitude`, `longitude`, `harga_layanan`, `biaya_admin`, `biaya_transport`, `total_bayar`, `status_pesanan`, `status_pembayaran`, `metode_pembayaran`, `bukti_pembayaran`, `tanggal_pembayaran`, `catatan`, `rating_customer`, `review_customer`, `created_at`, `updated_at`) VALUES
(1, 'TBR2025110001', 1, 1, 1, '2025-11-15', '10:00:00', 'home_service', 'Jl. Khatib Sulaiman No. 45, Padang', NULL, NULL, 75000.00, 5000.00, 10000.00, 90000.00, 'selesai', 'sudah_bayar', 'e-wallet', NULL, NULL, NULL, 5, 'Pelayanan sangat memuaskan! Pak Surya profesional dan ramah.', '2025-11-15 15:02:21', '2025-11-15 15:02:21'),
(2, 'TBR2025110002', 2, 2, 4, '2025-11-15', '14:00:00', 'home_service', 'Jl. Hayam Wuruk No. 23, Padang', NULL, NULL, 100000.00, 5000.00, 12000.00, 117000.00, 'selesai', 'sudah_bayar', 'transfer_bank', NULL, NULL, NULL, NULL, NULL, '2025-11-15 15:02:21', '2026-01-12 13:11:12'),
(3, 'TBR2025110003', 3, 3, 6, '2025-11-15', '16:00:00', 'ke_terapis', 'Jl. Sudirman No. 78, Padang', NULL, NULL, 65000.00, 5000.00, 0.00, 70000.00, 'selesai', 'belum_bayar', NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-15 15:02:21', '2026-01-12 13:11:03'),
(4, 'TBR2025110004', 4, 4, 9, '2025-11-14', '09:00:00', 'home_service', 'Jl. Imam Bonjol No. 89, Padang', NULL, NULL, 60000.00, 5000.00, 15000.00, 80000.00, 'selesai', 'sudah_bayar', 'cash', NULL, NULL, NULL, 5, 'Refleksi nya mantap, langsung fresh!', '2025-11-15 15:02:21', '2025-11-15 15:02:21'),
(5, 'TBR2025110005', 1, 1, 2, '2025-11-13', '11:00:00', 'home_service', 'Jl. Khatib Sulaiman No. 45, Padang', NULL, NULL, 85000.00, 5000.00, 10000.00, 100000.00, 'selesai', 'sudah_bayar', 'e-wallet', NULL, NULL, NULL, 5, 'Bekam nya oke banget!', '2025-11-15 15:02:21', '2025-11-15 15:02:21'),
(6, 'TBR2025110006', 2, 5, 11, '2025-11-12', '15:00:00', 'ke_terapis', 'Jl. Gajah Mada No. 56, Padang', NULL, NULL, 70000.00, 5000.00, 0.00, 75000.00, 'selesai', 'sudah_bayar', 'e-wallet', NULL, NULL, NULL, 4, 'Bagus, tapi agak lama nunggu', '2025-11-15 15:02:21', '2025-11-15 15:02:21'),
(7, 'TBR2025110007', 3, 1, 3, '2025-11-11', '10:00:00', 'home_service', 'Jl. Diponegoro No. 67, Padang', NULL, NULL, 50000.00, 5000.00, 8000.00, 63000.00, 'selesai', 'sudah_bayar', 'transfer_bank', NULL, NULL, NULL, 5, 'Mantap banget!', '2025-11-15 15:02:21', '2025-11-15 15:02:21'),
(8, 'TRG-20260112-7EFA43', 5, 1, 1, '2026-01-12', '19:58:00', 'home_service', 'Lubeg', NULL, NULL, 75000.00, 5000.00, 11500.00, 91500.00, 'selesai', 'belum_bayar', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-12 12:58:31', '2026-01-12 13:09:28'),
(9, 'TRG-20260119-DAF715', 5, 1, 2, '2026-01-21', '01:45:00', 'ke_terapis', 'Lubeg', NULL, NULL, 85000.00, 5000.00, 0.00, 90000.00, 'menunggu', 'belum_bayar', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-19 16:43:57', '2026-01-19 16:43:57'),
(10, 'TRG-20260119-E499E8', 5, 4, 9, '2026-01-20', '02:00:00', 'home_service', 'Lubeg', NULL, NULL, 60000.00, 5000.00, 21000.00, 86000.00, 'selesai', 'belum_bayar', 'cod', '', '2026-01-20 00:00:12', NULL, NULL, NULL, '2026-01-19 16:59:42', '2026-01-19 17:32:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `nama_aplikasi` varchar(100) NOT NULL DEFAULT 'TambaRaga',
  `email_admin` varchar(100) NOT NULL DEFAULT 'admin@tambaraga.id',
  `telepon_admin` varchar(50) NOT NULL DEFAULT '+62 812-3456-7890',
  `alamat_admin` text NOT NULL,
  `rekening_bca` varchar(50) DEFAULT NULL,
  `rekening_mandiri` varchar(50) DEFAULT NULL,
  `rekening_bni` varchar(50) DEFAULT NULL,
  `nama_rekening` varchar(100) NOT NULL DEFAULT 'PT TambaRaga Indonesia',
  `biaya_admin` int(11) NOT NULL DEFAULT 5000,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `nama_aplikasi`, `email_admin`, `telepon_admin`, `alamat_admin`, `rekening_bca`, `rekening_mandiri`, `rekening_bni`, `nama_rekening`, `biaya_admin`, `created_at`, `updated_at`) VALUES
(1, 'TambaRaga', 'admin@tambaraga.id', '+62 812-3456-7890', 'Padang, Sumatera Barat', '1234567890', '1234567890', '1234567890', 'PT TambaRaga Indonesia', 5000, '2026-01-19 17:26:29', '2026-01-19 17:26:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `terapis`
--

CREATE TABLE `terapis` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `foto` varchar(255) DEFAULT 'default.jpg',
  `spesialisasi` varchar(100) DEFAULT NULL,
  `pengalaman_tahun` int(11) DEFAULT 0,
  `sertifikasi` tinyint(1) DEFAULT 0,
  `rating` decimal(2,1) DEFAULT 0.0,
  `jumlah_review` int(11) DEFAULT 0,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `jarak_dari_pusat` decimal(5,2) DEFAULT NULL,
  `status` enum('aktif','nonaktif','cuti') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `terapis`
--

INSERT INTO `terapis` (`id`, `nama`, `foto`, `spesialisasi`, `pengalaman_tahun`, `sertifikasi`, `rating`, `jumlah_review`, `telepon`, `alamat`, `latitude`, `longitude`, `jarak_dari_pusat`, `status`, `created_at`) VALUES
(1, 'Bapak Surya', 'default.jpg', 'Pijat & Bekam', 8, 1, 4.9, 234, '081234567890', 'Jl. Pemuda No. 12, Padang', NULL, NULL, 2.30, 'aktif', '2025-11-15 15:02:21'),
(2, 'Ibu Sari', 'default.jpg', 'Akupuntur', 6, 1, 4.8, 189, '081234567891', 'Jl. Ahmad Yani No. 45, Padang', NULL, NULL, 3.10, 'aktif', '2025-11-15 15:02:21'),
(3, 'Pak Andi', 'default.jpg', 'Pijat Tradisional', 10, 1, 4.9, 312, '081234567892', 'Jl. Sudirman No. 78, Padang', NULL, NULL, 1.80, 'aktif', '2025-11-15 15:02:21'),
(4, 'Ibu Maya', 'default.jpg', 'Refleksi & Guasha', 5, 1, 4.7, 156, '081234567893', 'Jl. Veteran No. 23, Padang', NULL, NULL, 4.20, 'aktif', '2025-11-15 15:02:21'),
(5, 'Pak Budi', 'default.jpg', 'Bekam & Herbal', 7, 1, 4.8, 198, '081234567894', 'Jl. Gajah Mada No. 56, Padang', NULL, NULL, 2.80, 'aktif', '2025-11-15 15:02:21');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `terapis_populer`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `terapis_populer` (
`id` int(11)
,`nama` varchar(100)
,`spesialisasi` varchar(100)
,`rating` decimal(2,1)
,`jumlah_review` int(11)
,`total_pesanan` bigint(21)
,`total_pendapatan` decimal(32,2)
);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `tanggal_transaksi` timestamp NOT NULL DEFAULT current_timestamp(),
  `jumlah` decimal(10,2) NOT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `status` enum('pending','sukses','gagal') DEFAULT 'pending',
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `pesanan_id`, `tanggal_transaksi`, `jumlah`, `metode_pembayaran`, `status`, `keterangan`) VALUES
(1, 1, '2025-11-15 15:02:21', 90000.00, 'e-wallet', 'sukses', 'Pembayaran via OVO'),
(2, 2, '2025-11-15 15:02:21', 117000.00, 'transfer_bank', 'sukses', 'Transfer BCA'),
(3, 4, '2025-11-15 15:02:21', 80000.00, 'cash', 'sukses', 'Pembayaran tunai'),
(4, 5, '2025-11-15 15:02:21', 100000.00, 'e-wallet', 'sukses', 'Pembayaran via GoPay'),
(5, 6, '2025-11-15 15:02:21', 75000.00, 'e-wallet', 'sukses', 'Pembayaran via Dana'),
(6, 7, '2025-11-15 15:02:21', 63000.00, 'transfer_bank', 'sukses', 'Transfer Mandiri');

-- --------------------------------------------------------

--
-- Struktur untuk view `dashboard_stats`
--
DROP TABLE IF EXISTS `dashboard_stats`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `dashboard_stats`  AS SELECT (select count(0) from `pesanan` where cast(`pesanan`.`created_at` as date) = curdate()) AS `pesanan_hari_ini`, (select count(0) from `terapis` where `terapis`.`status` = 'aktif') AS `terapis_aktif`, (select coalesce(sum(`pesanan`.`total_bayar`),0) from `pesanan` where month(`pesanan`.`created_at`) = month(curdate()) and year(`pesanan`.`created_at`) = year(curdate()) and `pesanan`.`status_pembayaran` = 'sudah_bayar') AS `pendapatan_bulan_ini`, (select coalesce(avg(`pesanan`.`rating_customer`),0) from `pesanan` where `pesanan`.`rating_customer` is not null) AS `rating_rata_rata` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `terapis_populer`
--
DROP TABLE IF EXISTS `terapis_populer`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `terapis_populer`  AS SELECT `t`.`id` AS `id`, `t`.`nama` AS `nama`, `t`.`spesialisasi` AS `spesialisasi`, `t`.`rating` AS `rating`, `t`.`jumlah_review` AS `jumlah_review`, count(`p`.`id`) AS `total_pesanan`, coalesce(sum(`p`.`total_bayar`),0) AS `total_pendapatan` FROM (`terapis` `t` left join `pesanan` `p` on(`t`.`id` = `p`.`terapis_id`)) WHERE `t`.`status` = 'aktif' GROUP BY `t`.`id` ORDER BY count(`p`.`id`) DESC LIMIT 0, 10 ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `terapis_id` (`terapis_id`),
  ADD KEY `idx_pesanan` (`pesanan_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indeks untuk tabel `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori_layanan`
--
ALTER TABLE `kategori_layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `layanan_terapis`
--
ALTER TABLE `layanan_terapis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `terapis_id` (`terapis_id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_booking` (`kode_booking`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `terapis_id` (`terapis_id`),
  ADD KEY `layanan_id` (`layanan_id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `terapis`
--
ALTER TABLE `terapis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_id` (`pesanan_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `chat`
--
ALTER TABLE `chat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kategori_layanan`
--
ALTER TABLE `kategori_layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `layanan_terapis`
--
ALTER TABLE `layanan_terapis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `terapis`
--
ALTER TABLE `terapis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `chat`
--
ALTER TABLE `chat`
  ADD CONSTRAINT `chat_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_ibfk_3` FOREIGN KEY (`terapis_id`) REFERENCES `terapis` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `layanan_terapis`
--
ALTER TABLE `layanan_terapis`
  ADD CONSTRAINT `layanan_terapis_ibfk_1` FOREIGN KEY (`terapis_id`) REFERENCES `terapis` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `layanan_terapis_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_layanan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`terapis_id`) REFERENCES `terapis` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pesanan_ibfk_3` FOREIGN KEY (`layanan_id`) REFERENCES `layanan_terapis` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
