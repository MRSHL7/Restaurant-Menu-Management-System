-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 06:32 AM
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
-- Database: `db_php`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `menu_id` int(11) NOT NULL,
  `dish_name` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `food_type` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `available_date` date DEFAULT NULL,
  `description` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`menu_id`, `dish_name`, `category`, `food_type`, `price`, `available_date`, `description`) VALUES
(4, 'Idli', 'South Indian', 'Fast Food', 50.00, '2026-12-04', 'IDLI with delicious Shambhar and Green Chilli...'),
(5, 'Momos', 'North Indian', 'Fast Food', 120.00, '2026-12-04', 'Momos with Spicy Scezwhan .'),
(6, 'Vada Pav', 'Mumbai Special', 'Fast Food', 25.00, '2026-11-30', 'VADA PAV.....');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `mobile` int(11) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `food_preference` enum('Vegetarian','Non-Vegetarian') DEFAULT NULL,
  `city` enum('Mumbai','Pune','Nashik') DEFAULT NULL,
  `address` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `mobile`, `dob`, `food_preference`, `city`, `address`) VALUES
(1, 'Sahil Baniyal', 'baniyal.sahil@gmail.com', '$2y$10$HgtaQGJ4k6LN2pBoX8dkoumTrHsbnDmHX4t0AbOKBuVLjYYSyvds.', 2147483647, '2026-12-01', 'Non-Vegetarian', NULL, '110/B SHREENATH JYOTI C.H.S , OPP. NAVGHAR POLICE STATION\r\nNAVGHAR ATAK ROAD BHAYANDER EAST'),
(2, '', '', '$2y$10$8DiZF0Zyon4FmM5iF9V2o.yW7JwXV21frDrWC5R5nHPRRq.yMf/HW', 0, '0000-00-00', '', NULL, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`menu_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `menu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
