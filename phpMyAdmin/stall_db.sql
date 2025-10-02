-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2025 at 08:52 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stall_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `stall_id` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `payment_slip` varchar(255) NOT NULL,
  `status` enum('รออนุมัติ','อนุมัติ') NOT NULL DEFAULT 'รออนุมัติ',
  `booking_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `user_id`, `stall_id`, `username`, `payment_slip`, `status`, `booking_date`) VALUES
(1, 1, '2', 'admin', '', '', '2025-05-09 02:43:36'),
(2, 1, '3', 'admin', '', '', '2025-05-09 04:11:46'),
(3, 1, '4', 'admin', '', '', '2025-05-09 04:13:03'),
(4, 1, '5', 'admin', '', '', '2025-05-09 04:15:01'),
(5, 1, '9', 'admin', '', '', '2025-05-09 04:18:56'),
(6, 1, '10', 'admin', '', '', '2025-05-09 04:19:04'),
(10, 1, '2', 'admin', '', 'อนุมัติ', '2025-05-09 05:06:15'),
(14, 1, '3', 'admin', '', 'อนุมัติ', '2025-05-09 05:48:53'),
(15, 1, '2', 'admin', '', 'อนุมัติ', '2025-05-09 06:42:05'),
(16, 2, '4', 'pitdev9', '', 'อนุมัติ', '2025-05-10 09:12:45'),
(17, 2, '5', 'pitdev9', '', 'รออนุมัติ', '2025-05-12 20:35:15'),
(18, 2, '9', 'pitdev9', '', 'รออนุมัติ', '2025-05-12 20:39:08');

-- --------------------------------------------------------

--
-- Table structure for table `marketlist`
--

CREATE TABLE `marketlist` (
  `id` int(11) NOT NULL,
  `market_name` varchar(255) NOT NULL,
  `market_detail` varchar(255) NOT NULL,
  `market_price` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `market_status` varchar(255) NOT NULL DEFAULT 'รออนุมัติ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `marketlist`
--

INSERT INTO `marketlist` (`id`, `market_name`, `market_detail`, `market_price`, `status`, `market_status`) VALUES
(2, 'A1', 'ขนาด 6*6 ตารางเมตร', '3000', 'จองแล้ว', 'รออนุมัติ'),
(3, 'A2', 'ขนาด 6*6 ตารางเมตร', '3000', 'จองแล้ว', 'รออนุมัติ'),
(4, 'A3', 'ขนาด 6*6 ตารางเมตร', '3000', 'จองแล้ว', 'รออนุมัติ'),
(5, 'A4', 'ขนาด 3*3 ตารางเมตร', '1500', 'ไม่ว่าง', 'รออนุมัติ'),
(9, 'A5', 'ขนาด 3*3 ตารางเมตร', '1500', 'ไม่ว่าง', 'รออนุมัติ'),
(10, 'A6', 'ขนาด 3*3 ตารางเมตร', '1500', 'ว่าง', 'รออนุมัติ'),
(11, 'A7', 'ขนาด 8*8 ตารางเมตร', '4500', 'ว่าง', 'รออนุมัติ'),
(12, 'A8', 'ขนาด 8*8 ตารางเมตร', '4500', 'ว่าง', 'รออนุมัติ'),
(13, 'A9', 'ขนาด 8*8 ตารางเมตร', '4500', 'ว่าง', 'รออนุมัติ');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `surname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `role` varchar(255) NOT NULL,
  `profile_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `firstname`, `surname`, `email`, `phone`, `role`, `profile_image`) VALUES
(1, 'admin', '$2y$10$Dnps3fpG8DE7kzugEXZR0.wjfZkBUT6J1Ct6wfwnOwAJAvph9JIdS', 'admin', 'server', 'admin@gmail.com', '0123456789', 'admin', '1746709227_user.png'),
(2, 'pitdev9', '$2y$10$BdV3ujReEOi5mMdP8WPcKut0Ma1.ZcSVYx/BZn5zDobAc3BMFtWFK', 'pitchakorn', 'sakulthai', 'pitcha9@gmail.com', '0963549356', 'user', '1746861593_user.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `marketlist`
--
ALTER TABLE `marketlist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `marketlist`
--
ALTER TABLE `marketlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
