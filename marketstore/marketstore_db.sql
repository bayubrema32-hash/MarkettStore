-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 30, 2026 at 12:14 PM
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
-- Database: `marketstore_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Elektronik'),
(2, 'Fashion'),
(3, 'Makanan'),
(4, 'Aksesoris');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'pending',
  `payment_proof` varchar(255) DEFAULT NULL,
  `shipping_name` varchar(100) DEFAULT NULL,
  `shipping_phone` varchar(20) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `shipping_province` varchar(50) DEFAULT NULL,
  `shipping_city` varchar(50) DEFAULT NULL,
  `shipping_postal` varchar(10) DEFAULT NULL,
  `shipping_courier` varchar(20) DEFAULT NULL,
  `shipping_cost` int(11) DEFAULT 0,
  `payment_method` varchar(20) DEFAULT NULL,
  `order_notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `created_at`, `status`, `payment_proof`, `shipping_name`, `shipping_phone`, `shipping_address`, `shipping_province`, `shipping_city`, `shipping_postal`, `shipping_courier`, `shipping_cost`, `payment_method`, `order_notes`) VALUES
(1, 3, 0, '2026-01-30 05:48:51', 'processing', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL),
(2, 3, 250000, '2026-01-30 09:18:13', 'pending', NULL, 'Test User', '08123456789', 'Test Address', 'Test Province', 'Test City', '12345', '0', 15000, 'transfer', 'Test order'),
(3, 3, 250000, '2026-01-30 09:18:31', 'pending', NULL, 'Test User', '08123456789', 'Test Address', 'Test Province', 'Test City', '12345', '0', 15000, 'transfer', 'Test order'),
(4, 3, 250000, '2026-01-30 09:18:46', 'pending', NULL, 'Test User', '08123456789', 'Test Address', 'Test Province', 'Test City', '12345', '0', 15000, 'transfer', 'Test order'),
(5, 3, 250000, '2026-01-30 09:19:38', 'pending', NULL, 'Test User', '08123456789', 'Test Address', 'Test Province', 'Test City', '12345', '0', 15000, 'transfer', 'Test order'),
(6, 3, 250000, '2026-01-30 09:19:41', 'pending', NULL, 'Test User', '08123456789', 'Test Address', 'Test Province', 'Test City', '12345', '0', 15000, 'transfer', 'Test order'),
(7, 3, 13015000, '2026-01-30 09:19:44', 'pending', NULL, 'Test Customer', '08123456789', 'Jalan Test 123, Jakarta', 'DKI Jakarta', 'Jakarta Pusat', '12190', '0', 15000, 'transfer', 'Test order'),
(8, 3, 250000, '2026-01-30 09:21:06', 'pending', NULL, 'Test User', '08123456789', 'Test Address', 'Test Province', 'Test City', '12345', '0', 15000, 'transfer', 'Test order'),
(9, 3, 250000, '2026-01-30 09:21:09', 'delivered', NULL, 'Test User', '08123456789', 'Test Address', 'Test Province', 'Test City', '12345', '0', 15000, 'transfer', 'Test order'),
(10, 3, 13015000, '2026-01-30 09:21:11', 'pending', NULL, 'Test Customer', '08123456789', 'Jalan Test 123, Jakarta', 'DKI Jakarta', 'Jakarta Pusat', '12190', '0', 15000, 'transfer', 'Test order'),
(11, 3, 12015000, '2026-01-30 09:22:02', 'pending', NULL, 'Test Customer', '08123456789', 'Jalan Test 123, Jakarta', 'DKI Jakarta', 'Jakarta Pusat', '12190', '0', 15000, 'transfer', 'Test order');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `price`, `qty`) VALUES
(1, 0, 1, 13000000, 7),
(2, 1, 1, 13000000, 7),
(3, 7, 1, 13000000, 1),
(4, 10, 1, 13000000, 1),
(5, 11, 3, 12000000, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT 0.0,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `stock`, `description`, `rating`, `image`, `created_at`, `category_id`) VALUES
(1, 'Iphone 16', 13000000, 8, 'IP 16 hadir untuk menghadirkan pengalaman terbaik bagi Anda. Dengan teknologi terkini dan layanan unggulan, IP 16 memastikan setiap kebutuhan Anda terpenuhi dengan mudah, cepat, dan efisien.', 5.0, '697c366b362a9.webp', '2026-01-30 04:41:15', 1),
(2, 'Laptop Gaming ASUS ROG', 15000000, 5, 'Laptop gaming high-performance dengan prosesor Intel Core i7 terbaru, RAM 16GB DDR4, dan kartu grafis NVIDIA RTX 4060. Cocok untuk gaming, editing video, dan pekerjaan kreatif lainnya. Dilengkapi dengan SSD 512GB untuk kecepatan boot yang luar biasa.', 4.8, 'asus rog.jpeg', '2026-01-30 05:49:52', 1),
(3, 'Smartphone Samsung Galaxy S23', 12000000, 9, 'Smartphone flagship dengan kamera 108MP, layar AMOLED 6.7 inch 120Hz, dan baterai 5000mAh fast charging 65W. Menjalankan Android terbaru dengan performa yang powerful untuk semua kebutuhan sehari-hari.', 4.8, 'samsung.jpeg', '2026-01-30 05:49:52', 1),
(4, 'Headphone Sony WH-1000XM4', 5000000, 15, 'Headphone wireless dengan noise cancelling aktif, driver 40mm untuk bass yang powerful, dan baterai hingga 30 jam. Desain ergonomis yang nyaman untuk penggunaan seharian.', 4.6, 'headph.jpeg', '2026-01-30 05:49:52', 1),
(5, 'Mouse Logitech MX Master 3', 800000, 20, 'Mouse Profesional untuk Produktivitas Maksimal! Nikmati kontrol presisi, scroll super cepat, dan desain ergonomis yang nyaman seharian. Upgrade pengalaman kerjamu sekarang', 4.8, 'download (3).jpeg', '2026-01-30 05:49:52', 1),
(6, 'Keyboard Mechanical RGB', 600000, 25, 'Keyboard Mechanical RGB – Rasakan Sensasi Gaming dan Produktivitas Maksimal! Tombol taktis, respons cepat, dan lampu RGB keren yang bisa diatur sesuai gaya kamu. Upgrade setup-mu sekarang', 4.4, 'download (4).jpeg', '2026-01-30 05:49:52', 1),
(7, 'Kaos', 300000, 10, 'Simpel, Nyaman, dan Stylish! Cocok dipakai sehari-hari, mudah dipadu padankan, dan nyaman di kulit. Pilihan tepat untuk tampilan casualmu', 4.6, 'kaos.webp', '2026-01-30 06:29:42', 2),
(8, 'Kaos Slikpnot Metalic', 70000, 20, 'Kaos Slipknot Metallic – Tampil Keren, Tunjukkan Gairah Metalmu! Kaos resmi bergaya band legendaris Slipknot, nyaman dipakai, dan siap bikin look-mu makin edgy', 4.7, 'slikpnot.webp', '2026-01-30 06:30:26', 2),
(9, 'Kemeja Formal', 80000, 10, 'Tampil Rapi, Profesional, dan Elegan! Pilihan sempurna untuk ke kantor, meeting, atau acara resmi. Nyaman dipakai seharian dengan style yang tak lekang oleh waktu.', 4.9, 'kemeja.webp', '2026-01-30 06:30:59', 2),
(10, 'Celana Cargo', 120000, 15, 'Gaya Kasual dan Fungsional! Nyaman dipakai sehari-hari, banyak kantong praktis, siap menemani petualanganmu kapan saja.', 4.0, 'cargo.jpeg', '2026-01-30 06:31:41', 2),
(11, 'Celana Santai', 100000, 10, 'Nyaman dan Stylish untuk Aktivitas Sehari-hari! Ringan, adem, dan pas dipakai di rumah atau jalan-jalan santai.', 4.8, 'celana panjang outdoor.jpeg', '2026-01-30 06:32:22', 2),
(12, 'KueKlepon', 20000, 10, 'Kue Klepon Manis, Kenyal, dan Lumer di Mulut! Setiap gigitan menghadirkan sensasi gula merah yang manis dan kelapa parut yang gurih. Camilan tradisional yang bikin nagih', 4.9, 'klepon.jpeg', '2026-01-30 06:32:46', 3),
(13, 'Pangsit', 15000, 10, 'Pangsit Siap-siap ketagihan sama pangsit ini! Renyah di luar, lembut di dalam, dan penuh isian enak. Pas buat cemilan sore, makan bareng keluarga, atau teman nonton film.', 4.8, 'pangsit.jpeg', '2026-01-30 06:33:18', 3),
(14, 'Sop Makassar', 30000, 10, 'Hangat, Gurih, dan Penuh Rasa! Kuah kaya rempah, daging empuk, dan sayuran segar siap memanjakan lidahmu. Cocok untuk santapan hangat kapan saja', 4.7, 'sop daging.jpeg', '2026-01-30 06:33:48', 3),
(15, 'Bakso Malang', 20000, 10, 'Kenikmatan Gurih yang Bikin Nagih! Bakso kenyal, kuah hangat gurih, dan tambahan tahu, pangsit, serta mie siap memanjakan lidahmu.', 4.9, 'bakso.jpeg', '2026-01-30 06:34:15', 3),
(16, 'Sate Ayam', 17000, 10, 'Sate Ayam – Gurih, Lumer, dan Penuh Cita Rasa! Daging ayam pilihan ditusuk rapi, dibakar sempurna, dan disajikan dengan bumbu kacang khas yang bikin nagih', 4.7, 'sate.jpeg', '2026-01-30 06:34:40', 3),
(17, 'Jam Tangan Kasual', 150000, 10, 'Jam Tangan Kasual – Gaya Santai, Tetap Stylish! Cocok untuk aktivitas sehari-hari, nyaman dipakai, dan menambah penampilanmu makin keren', 0.0, 'Jam Tangan Kasual Pria Milanese Strap Tali Material Stainless Steel XC50 ORIGINAL.webp', '2026-01-30 06:35:39', 4),
(18, 'Ring SV-154', 300000, 20, 'Elegan, Stylish, dan Memikat! Desain modern dengan sentuhan klasik yang membuat penampilanmu semakin menawan.', 5.0, 'Cincin SV-154.jpg', '2026-01-30 06:36:08', 4),
(19, 'Italy Xaviya', 1500000, 10, 'Italy Xaviya – Elegansi Italia yang Memikat! Desain mewah, detail premium, dan kualitas terbaik yang membuatmu tampil percaya diri di setiap kesempatan', 5.0, 'Kalung Italy 18K Yaxiya 467.jpeg', '2026-01-30 06:37:02', 4),
(20, 'Golden Ring', 2000000, 10, 'Golden Ring – Kilau Emas yang Memikat! Desain elegan dan klasik, sempurna untuk menambah sentuhan mewah pada penampilanmu.', 5.0, 'cincin ciara golden ring.jpg', '2026-01-30 06:37:31', 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('customer','admin','super_admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(2, 'Super Admin', 'superadmin@marketstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', '2026-01-30 06:03:11'),
(3, 'bayu brema', 'bayubrema32@gmail.com', '$2y$10$COG5IGHTX0AyLmCtfdiYVOI0g/6wAnNsqCewbyZcnFydqqFsF.UQC', 'customer', '2026-01-30 06:03:11'),
(4, 'yesaya', 'yesaya@gmail.com', '$2y$10$NsxcKDOuLRtLQn4cJBy3e..Jdm3KD8eMTpwyNC60sNZmeCEPHhTHi', 'customer', '2026-01-30 08:30:34'),
(6, 'bayu', 'bayubrema322@gmail.com', '$2y$10$o8lZWyx93Hm9rhrIN/CVnOtFfi/BrzHs2vAB1D6G4/lWgEQbfV4Aq', 'admin', '2026-01-30 08:36:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
