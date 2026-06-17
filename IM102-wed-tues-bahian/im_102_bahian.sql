-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2026 at 05:17 PM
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
-- Database: `im_102_bahian`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`) VALUES
(1, 'Electronics'),
(2, 'Furniture'),
(3, 'Office Supplies'),
(4, 'Kitchen Appliances'),
(5, 'Sports Equipment');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `category_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `category_id`, `supplier_id`, `created_at`) VALUES
(1, 'Laptop', '15-inch business laptop', 45000.00, 10, 1, 1, '2026-06-15 01:33:54'),
(2, 'Smartphone', 'Android smartphone', 18000.00, 20, 1, 1, '2026-06-15 01:33:54'),
(3, 'Wireless Mouse', 'Bluetooth mouse', 800.00, 50, 1, 1, '2026-06-15 01:33:54'),
(4, 'Office Chair', 'Ergonomic office chair', 3500.00, 15, 2, 2, '2026-06-15 01:33:54'),
(5, 'Wooden Desk', 'Office work desk', 6000.00, 8, 2, 2, '2026-06-15 01:33:54'),
(6, 'Notebook Pack', 'Set of notebooks', 250.00, 100, 3, 3, '2026-06-15 01:33:54'),
(7, 'Ballpen Set', 'Pack of 10 pens', 120.00, 200, 3, 3, '2026-06-15 01:33:54'),
(8, 'Microwave Oven', '20L microwave oven', 5500.00, 12, 4, 2, '2026-06-15 01:33:54'),
(9, 'Electric Kettle', '1.7L kettle', 1200.00, 25, 4, 2, '2026-06-15 01:33:54'),
(10, 'Basketball', 'Official size basketball', 950.00, 30, 5, 3, '2026-06-15 01:33:54'),
(11, 'Tennis Racket', 'Professional racket', 2500.00, 10, 5, 3, '2026-06-15 01:33:54'),
(12, 'Yoga Mat', 'Non-slip yoga mat', 700.00, 40, 5, 3, '2026-06-15 01:33:54'),
(13, 'irong buang', 'lvl 99999999 mka rabies', 11.00, 1, 3, 2, '2026-06-15 02:14:05'),
(14, 'short', 'sasaa', 121.00, 11, 3, 1, '2026-06-17 15:09:34');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `contact_person` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_name`, `contact_person`, `phone`) VALUES
(1, 'TechSource Inc.', 'John Cruz', '09171234567'),
(2, 'Home Essentials Co.', 'Maria Santos', '09281234567'),
(3, 'Prime Distributors', 'Mark Reyes', '09391234567');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
