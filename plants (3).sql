-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2026 at 07:11 AM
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
-- Database: `plants`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`, `category_image`) VALUES
(16, 'Skin Care', 'https://images.pexels.com/photos/3762882/pexels-photo-3762882.jpeg?auto=compress&cs=tinysrgb&w=800'),
(23, 'Hair Care', 'https://images.unsplash.com/photo-1522337660859-02fbefca4702?w=800&auto=format&fit=crop'),
(24, 'Body Care', 'https://images.unsplash.com/photo-1617897903246-719242758050?w=800&auto=format&fit=crop'),
(25, 'Makeup', 'https://images.pexels.com/photos/2253835/pexels-photo-2253835.jpeg?auto=compress&cs=tinysrgb&w=800'),
(32, 'Fragrances', 'https://images.pexels.com/photos/1961795/pexels-photo-1961795.jpeg?auto=compress&cs=tinysrgb&w=800'),
(33, 'Bath & Shower', 'https://images.pexels.com/photos/6621250/pexels-photo-6621250.jpeg?auto=compress&cs=tinysrgb&w=800'),
(34, 'Men\'s Grooming', 'https://images.pexels.com/photos/3993323/pexels-photo-3993323.jpeg?auto=compress&cs=tinysrgb&w=800'),
(35, 'Wellness', 'https://images.pexels.com/photos/4046316/pexels-photo-4046316.jpeg?auto=compress&cs=tinysrgb&w=800'),
(38, 'Gift Sets', 'https://images.pexels.com/photos/1841841/pexels-photo-1841841.jpeg?auto=compress&cs=tinysrgb&w=800');

-- --------------------------------------------------------

--
-- Table structure for table `customer_bill`
--

CREATE TABLE `customer_bill` (
  `invoice_id` int(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `invoice_name` varchar(255) NOT NULL,
  `bill` varchar(255) DEFAULT NULL,
  `product_price` decimal(10,2) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_status` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_bill`
--

INSERT INTO `customer_bill` (`invoice_id`, `user_id`, `invoice_name`, `bill`, `product_price`, `transaction_id`, `payment_status`, `created_at`) VALUES
(1, 42, 'Test', '0', 151.00, '0', 'Failed Hash - success', '2026-02-27 00:59:41'),
(2, 42, 'aa', '0', 1.00, '60000000', 'Completed', '2026-02-27 01:04:42'),
(3, 42, 'aa', '0', 1.00, '0', 'Completed', '2026-02-27 01:08:54'),
(4, 42, 'aa', 'Paid', 1.00, '0c1738884df52904d1d9', 'Completed', '2026-02-27 01:18:47'),
(5, 42, 'aa', 'Paid', 1.00, '1133b1596dae61b21e83', 'Completed', '2026-02-27 02:40:59'),
(6, 43, 'xyz', 'Paid', 1.00, '689fb183dc64e3485478', 'Completed', '2026-02-27 02:49:46'),
(7, 42, 'aa', 'Paid', 1.00, '97ec381554ae22b8c41f', 'Completed', '2026-02-27 06:35:51'),
(8, 42, 'aa', 'Paid', 1.00, '5022205c6d6f8a67668a', 'Completed', '2026-03-02 00:33:01'),
(9, 42, 'aa', 'Paid', 1.00, '32f1325fa4a4bf9471ab', 'Completed', '2026-03-02 01:04:04'),
(10, 42, 'aa', 'Paid', 1.00, '9897df798b149b7c304a', 'Completed', '2026-03-02 01:27:35');

-- --------------------------------------------------------

--
-- Table structure for table `customer_bill_details`
--

CREATE TABLE `customer_bill_details` (
  `detail_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `product_price` decimal(10,0) NOT NULL,
  `total` decimal(10,0) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_bill_details`
--

INSERT INTO `customer_bill_details` (`detail_id`, `invoice_id`, `item_name`, `quantity`, `product_price`, `total`, `created_at`) VALUES
(0, 0, 'Moisturizing Cream', 1, 1, 1, '2026-02-27 01:04:42'),
(0, 0, 'Moisturizing Cream', 1, 1, 1, '2026-02-27 01:08:54'),
(0, 0, 'Face Serum', 1, 1, 1, '2026-02-27 01:18:47'),
(0, 0, 'Face Serum', 1, 1, 1, '2026-02-27 02:40:59'),
(0, 0, 'Moisturizing Cream', 1, 1, 1, '2026-02-27 02:49:46'),
(0, 0, 'Moisturizing Cream', 1, 1, 1, '2026-02-27 06:35:51'),
(0, 0, 'Moisturizing Cream', 1, 1, 1, '2026-03-02 00:33:01'),
(0, 0, 'Moisturizing Cream', 1, 1, 1, '2026-03-02 01:04:04'),
(0, 0, 'Face Serum', 1, 1, 1, '2026-03-02 01:27:35');

-- --------------------------------------------------------

--
-- Table structure for table `customer_reg`
--

CREATE TABLE `customer_reg` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `age` int(3) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_reg`
--

INSERT INTO `customer_reg` (`id`, `name`, `mobile`, `age`, `email`, `password`) VALUES
(1, '', '', 0, '', '$2y$10$opU.7FkkvZ7Fledy.43VrujlztOTWmRMflvKsV7g6Lc0yxRwuimEm'),
(2, 'Aishwarya', '9404925526', 22, 'aishwaryakadam@gmail.com', '$2y$10$xk19bxVtpiVvLLc.11xQ9efXkwIiIC/X.WxheeycgJ28ANSp1EpQ2'),
(3, 'rtg', '09404925526', 22, 'aishwaryakadam1@gmail.com', '$2y$10$NWet5J6VSxblYc/.1OS.n.EEU8N7vT2Ear0pW2GJbn9CYN7v/mk8u'),
(4, 'Daud', '09404925526', 23, 'daud@gmail.com', '$2y$10$qvK3TGiF7AolNHM5866.w.ptAj3JRqdbfBLEUPrLNKjbQ2gDEng9.');

-- --------------------------------------------------------

--
-- Table structure for table `product1`
--

CREATE TABLE `product1` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_description` text DEFAULT NULL,
  `product_img` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product1`
--

INSERT INTO `product1` (`product_id`, `product_name`, `category_id`, `product_price`, `product_description`, `product_img`, `created_at`, `user_id`) VALUES
(1, 'Moisturizing Cream', 16, 1.00, 'Hydrating cream for all skin types.', 'https://images.pexels.com/photos/3762882/pexels-photo-3762882.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:50:04', 0),
(2, 'Face Serum', 16, 1.00, 'Vitamin C serum for radiant skin.', 'https://images.pexels.com/photos/4046313/pexels-photo-4046313.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:50:04', 0),
(3, 'Matte Lipstick', 25, 1.00, 'Long-lasting matte finish in Ruby Red.', 'https://images.pexels.com/photos/2253835/pexels-photo-2253835.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:50:04', 0),
(4, 'Foundation', 25, 1500.00, 'Full coverage liquid foundation.', 'https://images.pexels.com/photos/2533266/pexels-photo-2533266.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:50:04', 0),
(5, 'Eye Shadow Palette', 25, 1200.00, '12 stunning neutral shades for day and night.', 'https://images.pexels.com/photos/208052/pexels-photo-208052.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:50:04', 0),
(6, 'Blush', 25, 850.00, 'Perfect pink glow for your cheeks.', 'https://images.pexels.com/photos/2533266/pexels-photo-2533266.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:50:04', 0),
(7, 'Herbal Shampoo', 23, 350.00, 'Sulfate-free cleansing formula for natural shine.', 'https://images.pexels.com/photos/3735149/pexels-photo-3735149.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:50:04', 0),
(8, 'Conditioner', 23, 400.00, 'Deep conditioning for silk hair and volume.', 'https://images.pexels.com/photos/3735158/pexels-photo-3735158.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:50:04', 0),
(9, 'Floral Perfume', 32, 2500.00, 'Sweet and summer floral scent that lasts all day.', 'https://images.pexels.com/photos/1961795/pexels-photo-1961795.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:50:04', 0),
(10, 'Body Lotion', 24, 500.00, 'Nourishing aloe vera body milk for smooth skin.', 'https://images.unsplash.com/photo-1617897903246-719242758050?w=800&auto=format&fit=crop', '2026-02-26 06:50:04', 0),
(11, 'Chamomile Body Wash', 33, 1.00, 'Calming chamomile extract for a relaxing shower.', 'https://images.pexels.com/photos/6621250/pexels-photo-6621250.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:53:59', 0),
(12, 'Eucalyptus Bath Salts', 33, 450.00, 'Revitalize your senses with pure eucalyptus salts.', 'https://images.pexels.com/photos/1619488/pexels-photo-1619488.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:53:59', 0),
(13, 'Sandalwood Beard Oil', 34, 799.00, 'Premium sandalwood oil for a soft, healthy beard.', 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop', '2026-02-26 06:53:59', 0),
(14, 'Cooling Shave Gel', 34, 300.00, 'Aloe-infused gel for a smooth, burn-free shave.', 'https://images.pexels.com/photos/846741/pexels-photo-846741.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:53:59', 0),
(15, 'Lavender Essential Oil', 35, 899.00, '100% pure lavender oil for stress relief and sleep.', 'https://images.pexels.com/photos/4046316/pexels-photo-4046316.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:53:59', 0),
(17, 'Ultimate Spa Hamper', 38, 4500.00, 'Luxury collection of our best skincare and scents.', 'https://images.pexels.com/photos/1841841/pexels-photo-1841841.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:53:59', 0),
(18, 'Mini Travel Glow Kit', 38, 1200.00, 'Portable essentials for a radiant look on the go.', 'https://images.pexels.com/photos/3616992/pexels-photo-3616992.jpeg?auto=compress&cs=tinysrgb&w=800', '2026-02-26 06:53:59', 0),
(21, 'Moisturizing Cream', 16, 1.00, 'rewq', 'img/output (9).png', '2026-03-01 07:36:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_description` text DEFAULT NULL,
  `product_img` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`product_id`, `product_name`, `category_id`, `product_price`, `product_description`, `product_img`, `created_at`, `user_id`) VALUES
(18, '1111', 24, 1.00, 'qwee', 'img/1772168633_Deployment Diagram.png', '2026-02-27 06:03:53', 42),
(19, 'cetaphil', 16, 1.00, 'qwerqwer rewq rew', 'img/1772176662_Component Diagram.png', '2026-02-27 08:17:42', 43),
(20, 'Moisturizing Cream', 25, 1.00, 'qwerfg', 'img/1772177115_Component Diagram.png', '2026-02-27 08:25:15', 43);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `mobile`, `email`, `password`, `address`, `gender`, `created_at`) VALUES
(42, 'aa', '1234512345', 'aa@gmail.com', '123', ' karad', 'Female', '2026-02-26 04:29:34'),
(43, 'xyz', '1234123412', 'xyz@gmail.com', '123', '123', 'Female', '2026-02-27 07:15:24');

-- --------------------------------------------------------

--
-- Table structure for table `user_buy`
--

CREATE TABLE `user_buy` (
  `buy_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `buy_date` datetime DEFAULT current_timestamp(),
  `product_img` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `orderStatus` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_cart`
--

CREATE TABLE `user_cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_img` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `added_at` datetime DEFAULT current_timestamp(),
  `product_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_cart`
--

INSERT INTO `user_cart` (`cart_id`, `user_id`, `product_id`, `product_img`, `quantity`, `added_at`, `product_price`) VALUES
(65, 34, 12, 'img/rosemary.jpeg', 1, '2025-03-28 12:28:28', 1.00),
(69, 36, 14, 'img/rose.jpeg', 1, '2025-03-28 13:23:33', 250.00),
(70, 36, 17, 'img/Orchid.jpeg', 1, '2025-03-28 13:24:04', 500.00),
(83, 41, 15, 'img/Tulip.jpeg', 1, '2025-04-21 10:27:21', 1.00),
(88, 32, 12, 'img/rosemary.jpeg', 1, '2025-06-13 09:22:24', 1.00),
(105, 42, 1, 'https://images.pexels.com/photos/3762882/pexels-photo-3762882.jpeg?auto=compress&cs=tinysrgb&w=800', 1, '2026-03-02 07:04:29', 1.00);

-- --------------------------------------------------------

--
-- Table structure for table `user_feed`
--

CREATE TABLE `user_feed` (
  `feed_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `rating` varchar(11) NOT NULL,
  `feedback_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_feed`
--

INSERT INTO `user_feed` (`feed_id`, `user_id`, `cart_id`, `rating`, `feedback_timestamp`, `message`) VALUES
(13, 32, 61, '5', '2025-03-29 01:11:48', 'website is good'),
(14, 42, 0, '4', '2026-02-27 00:50:33', 'hiiieee'),
(15, 42, 0, '3', '2026-02-27 00:50:59', '123'),
(16, 42, 0, '5', '2026-02-27 02:39:42', 'hellooo!!!'),
(17, 43, 0, '5', '2026-02-27 02:48:14', 'hello new review!!!'),
(18, 42, 99, '2', '2026-03-01 03:06:30', '123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `customer_bill`
--
ALTER TABLE `customer_bill`
  ADD PRIMARY KEY (`invoice_id`);

--
-- Indexes for table `customer_reg`
--
ALTER TABLE `customer_reg`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `product1`
--
ALTER TABLE `product1`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_buy`
--
ALTER TABLE `user_buy`
  ADD PRIMARY KEY (`buy_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `user_cart`
--
ALTER TABLE `user_cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `user_feed`
--
ALTER TABLE `user_feed`
  ADD PRIMARY KEY (`feed_id`),
  ADD KEY `cart_id` (`cart_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `customer_bill`
--
ALTER TABLE `customer_bill`
  MODIFY `invoice_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customer_reg`
--
ALTER TABLE `customer_reg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product1`
--
ALTER TABLE `product1`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `user_buy`
--
ALTER TABLE `user_buy`
  MODIFY `buy_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_cart`
--
ALTER TABLE `user_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `user_feed`
--
ALTER TABLE `user_feed`
  MODIFY `feed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_buy`
--
ALTER TABLE `user_buy`
  ADD CONSTRAINT `user_buy_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product1` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_cart`
--
ALTER TABLE `user_cart`
  ADD CONSTRAINT `user_cart_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product1` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
