-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Nov 2025 pada 09.02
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
-- Database: `buah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `fruits`
--

CREATE TABLE `fruits` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `latin_name` varchar(100) DEFAULT NULL,
  `vitamin` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `fruits`
--

INSERT INTO `fruits` (`id`, `name`, `latin_name`, `vitamin`, `price`, `image`, `created_at`) VALUES
(1, 'Watermelon', 'Citrullus lanatus', 'A, C, B6, B1, E, K', 15000.00, 'watermelon.jpeg', '2025-11-11 07:25:02'),
(2, 'Mangoesten', 'Garcinia mangostana', 'C, B9, B2, B1', 25000.00, 'mangoesteen.jpeg', '2025-11-11 07:25:24'),
(3, 'Banana', 'Musa', 'C, B6, A, B', 35000.00, 'banana.jpg', '2025-11-11 07:27:13'),
(4, 'Melon', 'Cucumis melo', 'A, C, B, K', 20000.00, 'melon.jpeg', '2025-11-11 07:29:09'),
(5, 'Starfruit', 'Averrhoa carambola', 'A, B, B5, B9, C', 15000.00, 'startfruit.jpeg', '2025-11-11 07:31:34'),
(6, 'Coconut', 'Cocos nucifera L.', 'C, E, B, K', 13000.00, 'coconut.jpeg', '2025-11-11 07:45:15'),
(7, 'Apple', 'Malus domestica', 'A, C, E, K', 18000.00, 'apple.jpeg', '2025-11-11 07:49:57'),
(8, 'Pineapple', 'Ananas comosus', 'C, B6, A', 22000.00, 'pineapple.jpeg', '2025-11-11 07:49:57'),
(9, 'Papaya', 'Carica papaya', 'A, C, E, K', 17000.00, 'papaya.jpeg', '2025-11-11 07:49:57'),
(10, 'Grape', 'Vitis vinifera', 'C, K, B1, B6', 26000.00, 'grape.jpeg', '2025-11-11 07:49:57'),
(11, 'Orange', 'Citrus sinensis', 'C, B1, B9', 20000.00, 'orange.jpeg', '2025-11-11 07:59:34');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `fruits`
--
ALTER TABLE `fruits`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `fruits`
--
ALTER TABLE `fruits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
