-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 25 Bulan Mei 2026 pada 06.30
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pemesanan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `nama_makanan` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `status` enum('tersedia','habis') DEFAULT 'tersedia',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menus`
--

INSERT INTO `menus` (`id`, `nama_makanan`, `deskripsi`, `harga`, `gambar`, `kategori`, `status`, `created_at`) VALUES
(6, 'Nasi Ayam Geprek', 'Nasi + Ayam + Sambal', 12000.00, 'uploads/1779519766_ayam geprek', 'Makanan', 'tersedia', '2026-05-23 07:02:46'),
(7, 'Nasi Kebuli', 'Nasi Briyani + Ayam Bumbu Rempah', 20000.00, 'uploads/1779519863_nasi kebuli', 'Makanan', 'tersedia', '2026-05-23 07:04:23'),
(8, 'Soto Ayam', 'enakk', 10000.00, 'uploads/1779520006_soto ayam', 'Makanan', 'tersedia', '2026-05-23 07:06:46'),
(9, 'Mie Ayam', 'Enakk', 13000.00, 'uploads/1779520040_mie ayam', 'Makanan', 'tersedia', '2026-05-23 07:07:20'),
(10, 'Nasi Padang', 'Nikmatt', 15000.00, 'uploads/1779520071_nasi padang', 'Makanan', 'tersedia', '2026-05-23 07:07:51'),
(11, 'Nasi Pecel', 'enakk', 20000.00, 'uploads/1779520119_nasi pecel', 'Makanan', 'tersedia', '2026-05-23 07:08:39'),
(13, 'Jus Mangga', 'Segerr', 10000.00, 'uploads/1779520748_Jus Mangga', 'Minuman', 'tersedia', '2026-05-23 07:19:08'),
(15, 'Jus Strawbery', 'segerr', 10000.00, 'uploads/1779521019_Jus Strawbery', 'Minuman', 'tersedia', '2026-05-23 07:23:39'),
(16, 'Jus Buah Naga', 'Segerr', 10000.00, 'uploads/1779521134_Jus Buah Naga', 'Minuman', 'tersedia', '2026-05-23 07:25:34'),
(17, 'Martabak Mini', 'Bisa Request Toping', 12000.00, 'uploads/1779521600_Martabak Mini', 'Cemilan', 'tersedia', '2026-05-23 07:33:20'),
(18, 'Takoyaki', 'Bisa Request Isi', 15000.00, 'uploads/1779521733_Takoyaki', 'Cemilan', 'tersedia', '2026-05-23 07:35:33'),
(19, 'Dimsum Mentai', 'Dimsum Terenakk', 15000.00, 'uploads/1779521792_Dimsum Mentai', 'Cemilan', 'tersedia', '2026-05-23 07:36:32'),
(20, 'Pisang Crispy', 'Bisa Request Toping', 15000.00, 'uploads/1779521926_Pisang Crispy', 'Cemilan', 'tersedia', '2026-05-23 07:38:46'),
(21, 'Jus Alpukat', 'Segerr', 10000.00, 'uploads/1779522365_Jus Alpukat', 'Minuman', 'tersedia', '2026-05-23 07:46:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tanggal_pesan` datetime DEFAULT current_timestamp(),
  `total_harga` decimal(10,2) NOT NULL,
  `status_pesanan` enum('menunggu pembayaran','diproses','dikirim','selesai','dibatalkan') DEFAULT 'menunggu pembayaran',
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `alamat_pengiriman` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `tanggal_pesan`, `total_harga`, `status_pesanan`, `metode_pembayaran`, `alamat_pengiriman`) VALUES
(1, 2, '2026-05-23 12:34:38', 85000.00, 'diproses', 'Transfer Bank', 'ihydiwhod'),
(2, 4, '2026-05-23 12:39:08', 25000.00, 'menunggu pembayaran', 'ShopeePay', 'jghivfjh'),
(3, 2, '2026-05-23 14:22:00', 32000.00, 'dikirim', 'Transfer Bank', 'vhsisbjvxhi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `menu_id`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(7, 3, 6, 1, 12000.00, 12000.00),
(8, 3, 7, 1, 20000.00, 20000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `nama_lengkap`, `no_telp`, `alamat`, `created_at`) VALUES
(1, 'admin', 'admin123', 'admin', 'Administrator', '081234567890', 'Kantor Pusat', '2026-05-23 03:59:46'),
(2, 'user', 'user123', 'pelanggan', 'Nur Saputra', '089876543210', 'Panjang Wetan', '2026-05-23 03:59:46'),
(3, 'putra', 'putra123', 'pelanggan', 'Nur Saputra Gustian', '085659667812', 'Perum Bumi Jaya Indah Blok AQ-10 RT.003/RW.014 Ciseureuh Purwakarta 41118', '2026-05-23 05:03:53'),
(4, 'sila', 'sila123', 'pelanggan', 'Nur Saputra Gustian', '085659667812', 'Perum Bumi Jaya Indah Blok AQ-10 RT.003/RW.014 Ciseureuh Purwakarta 41118', '2026-05-23 05:08:36');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
