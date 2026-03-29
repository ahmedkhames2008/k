-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 28, 2026 at 07:39 PM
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
-- Database: `ecommerce_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(4, 'Alaa', 'khloud.fesal.23032@gmail.com', 'fcrbgbtr', '2026-03-26 08:32:55'),
(5, 'khloud', 'khloud.fesal.23032@gmail.com', 'hvdsljvh', '2026-03-28 08:50:36'),
(6, 'khloud', 'khloud.fesal.23032@gmail.com', 'ghtfg', '2026-03-28 11:25:01'),
(7, 'khloud', 'khloud.fesal.23032@gmail.com', 'hkfyu', '2026-03-28 11:43:25'),
(8, 'Alaa', 'khloud.fesal.23032@gmail.com', '\r\n', '2026-03-28 11:44:54');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `address`, `total`, `created at`) VALUES
(5, 'khloud', 'khloud.fesal.23032@gmail.com', 'alex', 17080.00, '2026-03-26 08:31:27'),
(6, 'khloud', 'khloud.fesal.23032@gmail.com', 'alex', 8000.00, '2026-03-28 08:17:29'),
(7, 'khloud', 'khloud.fesal.23032@gmail.com', 'cairo', 10240.00, '2026-03-28 08:49:57'),
(8, 'khloud', 'khloud.fesal.23032@gmail.com', 'cairo', 500.00, '2026-03-28 11:24:23'),
(9, 'khloud', 'khloud.fesal.23032@gmail.com', 'cairo', 11000.00, '2026-03-28 11:42:53'),
(10, 'Alaa', 'khloud.fesal.23032@gmail.com', 'alex', 650.00, '2026-03-28 11:44:29'),
(11, 'Alaa', 'khloud.fesal.23032@gmail.com', 'alex', 0.00, '2026-03-28 11:44:34');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `description`) VALUES
(2, 'clothing', 500.00, 'clothing.png', 'this is brand cloting'),
(4, 'Laptop', 10000.00, 'laptop.png', 'This is a modern Laptop'),
(5, 'Accessories', 50.00, 'acc.png', 'This is Accessories'),
(6, 'Accessories', 40.00, 'acc2.png', 'This is Accessories'),
(8, 'dinner', 200.00, 'bread and milk.png', 'This is a Dinner'),
(11, 'mobile', 5000.00, 'mobile.png', 'This is mobile');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
