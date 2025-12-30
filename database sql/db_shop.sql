-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Des 2025 pada 07.47
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_shop`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$Zszm7m4wYM3ZjRU/72SLaOr1Ku59XMsnvMqwgSDSkWZdZudVb.H72'),
(2, 'atmin', 'atmin@gmail.com', '$2y$10$TB5v3yHP8hA1PESrbzjGJeo2GjPbKciWtQtagGykVYKYzXQhFxJgK'),
(9, 'almi', 'almi@gmail.com', '$2y$10$P4Q2wcKaChyg0AkG.CjhjuuCxGO9moRYQavSnOAeLE.FCnxNgm8Pe'),
(10, 'markejul', 'markejul@gmail.com', '$2y$10$vGWDeQH.PPt0PaCnoAXm7.7Q2RMjcq75wijO5ObDDUzI48D2LRUpm');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cart`
--

INSERT INTO `cart` (`id`, `users_id`, `product_id`, `quantity`, `price`, `created_at`) VALUES
(31, 4, 13, 1, 0.00, '2025-11-11 06:06:00'),
(32, 4, 5, 1, 0.00, '2025-11-11 06:06:04'),
(33, 4, 9, 1, 0.00, '2025-11-11 06:06:07'),
(34, 1, 9, 1, 0.00, '2025-11-11 10:48:26'),
(35, 1, 14, 1, 0.00, '2025-11-11 10:48:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `number` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `number`, `message`, `created_at`) VALUES
(1, 'almi', 'almianjani86@gmail.com', '082250217282', 'keren min\r\n', '2025-11-11 05:58:19'),
(2, 'dedeee', 'dedee2@gmail.com', '081234780022', 'tolong perbaiki lagi jahitan nya', '2025-11-11 06:07:41'),
(3, 'nyoman ', 'nyomanpradipa9@gmail.com', '08978808145', 'eek', '2025-12-17 06:26:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `method` varchar(50) NOT NULL,
  `total_products` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_status` varchar(20) DEFAULT 'pending',
  `placed_on` datetime DEFAULT current_timestamp(),
  `status` enum('pending','paid','shipped','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `bukti_pembayaran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `users_id`, `name`, `number`, `address`, `method`, `total_products`, `total_price`, `payment_status`, `placed_on`, `status`, `created_at`, `bukti_pembayaran`) VALUES
(59, 6, 'nyoman', '08978808145', 'jl gunung bromo no 39 sampit', 'COD', 'testing x1', 100000.00, 'pending', '2025-12-17 13:29:19', 'pending', '2025-12-17 06:29:19', ''),
(60, 6, 'nyoman', '08978808145', 'jl gunung bromo no 39 sampit', 'COD', 'almi x1', 1000000.00, 'pending', '2025-12-17 13:31:38', 'pending', '2025-12-17 06:31:38', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL DEFAULT 0,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) NOT NULL,
  `seller_id` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `created_at`, `image`, `seller_id`) VALUES
(1, 'Tas Rotan Cantik', 'Tas rotan khas Palangka Raya dengan motif elegan, cocok untuk acara formal', 500000, 5, '2025-10-23 14:30:55', 'gambar1.png', 0),
(2, 'Tas Rotan Cantik', 'Tas rotan khas Palangka Raya dengan motif elegan, cocok untuk acara formal.', 500000, 3, '2025-10-31 14:46:34', 'gambar2.png', 0),
(3, 'Tas Rotan Cantik ', 'Tas rotan khas Palangka Raya dengan motif elegan, cocok untuk acara formal.', 500000, 3, '2025-10-31 14:46:34', 'gambar3.png', 0),
(4, 'Tas Rotan Yang Di Anyam', 'Tas rotan khas Palangka Raya yang di anyam dengan penuh kasih.', 350000, 4, '2025-10-31 14:46:34', 'gambar4.png', 0),
(5, 'Tas Rotan Corak Rotan', 'Tas rotan khas Palangka Raya yang bisa digunakan di acara formal/tidak formal.', 400000, 4, '2025-10-31 14:46:34', 'gambar5.png', 0),
(6, 'Tas Rotan Dengan Motif Yang Full Rotan', 'Tas rotan khas Palangka Raya yang bisa digunakan di berbagai kegiatan acara.', 450000, 2, '2025-10-31 14:46:34', 'gambar6.png', 0),
(7, 'Tas Rotan Cantik', 'Tas rotan khas Palangka Raya yang bisa digunakan di berbagai kegiatan acara.', 250000, 7, '2025-10-31 14:46:34', 'gambar7.png', 0),
(8, 'Tas Rotan Cantik', 'Tas rotan khas Palangka Raya yang bisa digunakan di berbagai kegiatan acara.', 300000, 7, '2025-10-31 14:46:34', 'gambar8.png', 0),
(9, 'Tas Rotan Cantik', 'Tas rotan khas Palangka Raya yang bisa digunakan di berbagai kegiatan acara.', 350000, 3, '2025-10-31 14:46:34', 'gambar12.png', 0),
(10, 'Tas Rotan Cantik', 'Tas rotan khas Palangka Raya yang bisa digunakan di berbagai kegiatan acara.', 350000, 2, '2025-10-31 14:46:34', 'hai2.png', 0),
(11, 'Tas Rotan Cantik', 'Tas rotan khas Palangka Raya yang bisa digunakan di berbagai kegiatan acara.', 350000, 1, '2025-10-31 14:46:34', 'miniteng2.png', 0),
(12, 'Tas Rotan Ganteng', 'Tas rotan khas Palangka Raya yang bisa digunakan di berbagai kegiatan acara. Cocok untuk pria dengan desain yang elegan.', 400000, 5, '2025-10-31 14:46:34', 'tas-cowo.png', 0),
(13, 'Tas Rotan Ganteng', 'Tas rotan khas Palangka Raya yang bisa digunakan di berbagai kegiatan acara. Cocok untuk pria dengan desain yang elegan.', 400000, 5, '2025-10-31 14:46:34', 'tass.png', 0),
(14, 'Tas Rotan Cantik', 'Tas rotan khas Palangka Raya yang bisa digunakan di berbagai kegiatan acara.', 500000, 1, '2025-10-31 14:46:34', 'tas-tenteng.png', 0),
(15, 'Gelang Dari Rotan', 'Tas rotan khas Palangka Raya yang di buat dengan desain kekinian.', 15000, 20, '2025-10-31 14:46:34', 'gelang.png', 0),
(16, 'testing', NULL, 100000, 0, '2025-11-21 13:39:04', 'download.jpg', 0),
(17, 'almi', 'ga dijual', 1000000, 1, '2025-12-17 04:30:08', 'Cuplikan layar 2025-11-26 190646.png', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `is_toko` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `phone`, `address`, `is_toko`) VALUES
(1, 'almi', 'almianjani86@gmail.com', '$2y$10$yZuF92BfCC2nN8D3VnLZMek6l5DvVHOHVCCxIeXUAWHlc5F1NP1hG', '2025-10-21 13:00:09', '', '', 0),
(2, 'betran', 'betran23@gmail.com', '$2y$10$jMKZpL9dN9dTgJLTwiI1GOb1rm1t2QD31G3HQkeR3cPZh.KUDee.W', '2025-10-24 04:34:16', '', '', 0),
(3, 'delima', 'delima22@gmail.com', '$2y$10$fr9a9TiKGOL50Ln0kGWyruEi.o9hVsRT0pLuga..Ubba1WjKZbTmC', '2025-10-28 09:23:43', '', '', 0),
(4, 'niaa', 'nia2@gmail.com', '$2y$10$siMAD/5o1V2ZMNyyN2AWyuYcdTjmLO9F9mh/KbScA7Yft5PQdaNWO', '2025-11-02 16:12:58', '', '', 0),
(5, 'dedee', 'dedee2@gmail.com', '$2y$10$8rc1rO5EK8mDLA4Q5XUII.8USQXA0lWjCNdN1XSgyETV4Wb7vQgty', '2025-11-05 19:50:26', '', '', 0),
(6, 'nyoman', 'nyomanpradipa9@gmail.com', '$2y$10$dg2Ow10RhHEJ2RCA0awRnuzPIRBgwLP1RtWZxlE4eXXCUGRGdvLzi', '2025-11-21 11:23:09', '08978808145', 'jl gunung bromo no 39 sampit', 1),
(8, 'tester', 'tester@gmail.com', '$2y$10$xAjtYKHqG5NA8J50K6AYv.MoDyMQxLcR6XoUTs3KArg6Ygshag8zS', '2025-11-21 15:21:00', '087236353525', 'jl.kemana saja', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `wishlist`
--

INSERT INTO `wishlist` (`id`, `users_id`, `product_id`, `created_at`) VALUES
(6, 1, 15, '2025-11-05 17:57:14'),
(7, 1, 14, '2025-11-05 18:04:06'),
(8, 4, 13, '2025-11-05 19:12:36'),
(9, 3, 4, '2025-11-05 19:16:05'),
(10, 3, 8, '2025-11-05 19:16:07'),
(11, 3, 5, '2025-11-05 19:21:15'),
(12, 3, 12, '2025-11-05 19:21:18'),
(13, 5, 15, '2025-11-05 19:50:48'),
(14, 4, 5, '2025-11-11 05:47:11'),
(15, 4, 9, '2025-11-11 06:05:54'),
(16, 1, 9, '2025-11-11 10:48:14'),
(17, 6, 15, '2025-11-21 11:23:54');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cart_user` (`users_id`),
  ADD KEY `fk_cart_product` (`product_id`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_id` (`users_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_id` (`users_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
