-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2024 at 11:15 AM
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
-- Database: `jewelry`
--

-- --------------------------------------------------------

--
-- Table structure for table `menitems`
--

CREATE TABLE `menitems` (
  `id` int(11) NOT NULL,
  `description` varchar(100) NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `stock` int(11) NOT NULL,
  `color` varchar(100) NOT NULL,
  `type` varchar(100) NOT NULL,
  `imageurl` varchar(200) NOT NULL,
  `created` datetime NOT NULL DEFAULT current_timestamp(),
  `discounted_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menitems`
--

INSERT INTO `menitems` (`id`, `description`, `price`, `stock`, `color`, `type`, `imageurl`, `created`, `discounted_price`) VALUES
(1, 'Personalized 925 Sterling Silver Bracelet.Gift for boyfriend', 201, 7, 'silver', 'Bracelet', '1men.webp', '2024-12-01 11:23:26', 160.80),
(2, 'Stanless Steel Breaded Bracelet.for him bracelet', 155, 55, 'silver', 'Bracelet', '2men.jpg', '2024-12-01 11:24:51', 124.00),
(3, 'Silver Breaded Men Bracelet.Husband Gift.Boyfreind', 190, 9, 'silver', 'Bracelet', '4men.jpeg', '2024-12-01 15:01:41', 152.00),
(4, 'bradded stanless steal bracelet.Husband gift', 199, 18, 'silver', 'Bracelet', '3men.webp', '2024-12-12 15:02:03', 159.20),
(5, 'Simple Stanless steal Men Necklace', 90, 6, 'silver', 'Necklace', '14men.webp', '2024-11-22 15:02:19', 72.00),
(6, 'Silver and Black Bracelet.Father Gift.Friends Gift', 210, 11, 'silver', 'Bracelet', '5men.jpg', '2024-12-11 15:01:52', 168.00),
(7, 'Gold Men Bracelet.Grandpa Gift.Father Gift', 151, 15, 'gold', 'Bracelet', '6men.jpg', '2024-12-22 15:03:21', 120.80),
(8, 'Gold Bracelet filled with Dimond.Father Gift', 200, 10, 'gold', 'Bracelet', '7men.jpg', '2024-12-13 15:03:32', 160.00),
(9, 'Unique Silver and Blue bracelet.Boyfriend Gift', 358, 50, 'silver', 'Bracelet', '8men.jpg', '2024-10-28 15:03:44', 286.40),
(10, 'Strong Gold necklace.Father Gift.Friend Gift', 121, 30, 'gold', 'Necklace', '16men.jpg', '2024-11-20 15:03:09', 96.80),
(11, 'Blue and Silver stanless steal ring', 151, 12, 'silver', 'Ring', '20men.jpg', '2024-12-01 17:50:54', 120.80),
(12, 'Black and Gold Ring .Grandparent Gift.Father Gift', 120, 22, 'gold', 'Ring', '22men.jpg', '2024-12-24 15:04:13', 96.00),
(13, 'Simple Black bracelet.Brother Gift.Friends Gift', 110, 10, 'black', 'Bracelet', '11men.jpg', '2024-12-19 15:02:41', 88.00),
(14, 'Simple night out bracelet.Boyfriend Gift', 100, 15, 'black', 'Bracelet', '12men.jpg', '2024-11-01 15:03:58', 80.00),
(15, 'Black Breaded bracelet.Boyfrind Gift.Brother Gift', 158, 17, 'black', 'Bracelet', '13men.jpg', '2024-12-03 15:04:27', 126.40),
(16, 'Silver necklace.Brother Gift.Boyfriend Gift', 136, 26, 'silver', 'Necklace', '15men.webp', '2024-11-23 15:04:43', 108.80),
(17, 'Simple silver ring.Father Gift.Grandparent Gift', 96, 51, 'silver', 'Ring', '21men.jpg', '2024-10-15 15:02:55', 76.80),
(18, 'Simple Black Ring ', 186, 30, 'black', 'Ring', '23men.jpg', '2024-12-26 15:04:55', 148.80),
(19, 'silver ring', 100, 3, 'Silver', 'ring', '24men.webp', '2024-12-11 09:09:13', 80.00);

-- --------------------------------------------------------

--
-- Table structure for table `orderitems`
--

CREATE TABLE `orderitems` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderitems`
--

INSERT INTO `orderitems` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(5, 6, 8, 1, 200.00),
(6, 6, 9, 1, 358.00),
(7, 7, 16, 1, 136.00),
(8, 7, 17, 1, 96.00),
(9, 8, 7, 1, 151.00),
(10, 1, 12, 1, 120.00),
(11, 1, 15, 1, 158.00),
(0, 0, 19, 1, 100.00),
(0, 0, 13, 1, 0.00),
(0, 0, 16, 1, 0.00),
(0, 0, 19, 1, 100.00),
(0, 0, 17, 1, 0.00),
(0, 7, 16, 1, 0.00),
(0, 8, 16, 1, 136.00),
(0, 9, 17, 1, 96.00),
(0, 10, 16, 1, 108.80);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL,
  `status` enum('Pending','Shipped','Delivered') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `status`) VALUES
(1, 4, '2024-12-04 14:45:38', 'Shipped'),
(2, 4, '2024-12-11 09:21:55', 'Shipped'),
(3, 4, '2024-12-11 09:26:00', 'Delivered'),
(4, 4, '2024-12-11 09:26:47', ''),
(5, 4, '2024-12-11 09:31:48', ''),
(7, 4, '2024-12-11 11:04:52', ''),
(8, 4, '2024-12-11 15:22:12', ''),
(9, 7, '2024-12-11 16:05:55', ''),
(10, 8, '2024-12-19 12:00:47', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` varchar(50) DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `role`) VALUES
(1, 'ghinwa abo sahyoun', '$2y$10$dRIdNT0ifR3KhHjPv6dsuevDD4KAry1Y29Zj1kG.NqqWGWrpKxyEm', 'ghinwaabousahyoun9@gmail.com', 'customer'),
(2, 'karam abo sahyoun', '$2y$10$oITTDo6yQPZHT9Y5xHl.juS0.XiByYbCOLncQBZa3fWUWSk.OkMfC', 'karamabousahyoun@gmail.com', 'customer'),
(4, 'salma', '$2y$10$fz8h2q7.yMwh1t1V0N0P9u55AuQDuxO1FJWQLUN5m2VBzninJ94Zi', 'salma9@gmail.com', 'customer'),
(5, 'ahmad', '$2y$10$2PIST3rtO6hNdo2Z4jqIbOhsQ866xk2Ggou/whobf8jxl2ELNkJ2m', 'jewelryadmin@gmail.com', 'admin'),
(6, '', '$2y$10$KmIUGzSjcFV6SuK5X2u3/OmCI1sVRSA/2yq9d7Bq4h6GFX40tmwWG', '', 'user'),
(7, 'ghinwa', '$2y$10$xsyrWsbtL5DTHYljjbR9N.3/AgDgC6WJmqfTh8lgLUWcOe0Sflqgu', 'ghinwaabousahyoun@gmail.com', 'user'),
(8, 'ali', '$2y$10$Z5jqdOIGcsVoLB3fd9/mvO/B5r6DJt35AZkD37Kir4zW6mon7sRBy', 'ali@gmail.com', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menitems`
--
ALTER TABLE `menitems`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menitems`
--
ALTER TABLE `menitems`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
