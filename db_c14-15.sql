-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 27, 2026 at 10:03 AM
-- Server version: 5.7.24
-- PHP Version: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_c14-15`
--

-- --------------------------------------------------------

--
-- Table structure for table `bundle_info`
--

CREATE TABLE `bundle_info` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bundle_name` varchar(255) NOT NULL,
  `group_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group` varchar(255) NOT NULL,
  `special_notes` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(6) UNSIGNED NOT NULL,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `datetime_loan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `datetime_return` datetime DEFAULT NULL,
  `datetime_returnby` datetime NOT NULL,
  `return_condition` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `student_id`, `item_id`, `datetime_loan`, `datetime_return`, `datetime_returnby`, `return_condition`) VALUES
(8, 132456, 1, '2026-10-06 14:40:32', '2026-10-08 14:40:18', '2026-10-06 12:40:18', NULL),
(44, 111222, 4, '2026-10-08 11:34:45', '2026-10-14 13:02:00', '2026-10-16 11:34:00', 'goed'),
(45, 999999, 3, '2026-10-08 11:42:43', '2026-10-08 11:42:43', '2026-10-09 11:42:00', NULL),
(46, 99, 1, '2026-10-12 12:53:19', '2026-10-22 13:03:00', '2026-10-19 12:53:00', 'test5'),
(47, 515610, 2, '2026-10-12 13:04:26', '2026-10-14 14:06:00', '2026-10-15 13:04:00', 'goed'),
(48, 1435, 4, '2026-10-12 13:12:41', '2026-10-22 13:12:00', '2026-10-22 13:12:00', ''),
(49, 98765, 1, '2026-10-12 13:14:09', NULL, '2026-10-22 13:14:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `item_id`
--

CREATE TABLE `item_id` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(80) NOT NULL,
  `item_group` varchar(255) DEFAULT NULL,
  `loan_status` bigint(20) NOT NULL DEFAULT '0',
  `location` bigint(20) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `original_condition` varchar(255) DEFAULT NULL,
  `condition_1` varchar(255) DEFAULT NULL,
  `condition_2` varchar(255) DEFAULT NULL,
  `condition_3` varchar(255) DEFAULT NULL,
  `original_condition_photo` varchar(255) DEFAULT NULL,
  `condition_1_photo` varchar(255) DEFAULT NULL,
  `condition_2_photo` varchar(255) DEFAULT NULL,
  `condition_3_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `item_id`
--

INSERT INTO `item_id` (`id`, `item_name`, `item_group`, `loan_status`, `location`, `description`, `original_condition`, `condition_1`, `condition_2`, `condition_3`, `original_condition_photo`, `condition_1_photo`, `condition_2_photo`, `condition_3_photo`) VALUES
(1, 'kabel 1', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Kabel 2', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'test 11:00', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Test: 11:01', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'test lenen 5', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_login`
--

CREATE TABLE `tb_login` (
  `id` int(250) NOT NULL,
  `username` varchar(250) NOT NULL,
  `user_password` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tb_login`
--

INSERT INTO `tb_login` (`id`, `username`, `user_password`, `email`) VALUES
(1, 'Bart2280', '#Admin1234#', 'bartweijenberg@vistacollege.nl'),
(2, 'Student', '#Student1234#', '515610@vistacollege.nl');

-- --------------------------------------------------------

--
-- Table structure for table `tb_users`
--

CREATE TABLE `tb_users` (
  `id` int(250) NOT NULL,
  `username` varchar(250) NOT NULL,
  `user_password` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tb_users`
--

INSERT INTO `tb_users` (`id`, `username`, `user_password`, `email`) VALUES
(1, 'test1', '$2y$10$Dq5oAYa3GER.6STRXFuMD.bGybEz2HzXnT7DjU5iOkzcQL0y6WWLO', '515610@vistacollege.nl'),
(2, 'Koopmans', '$2y$10$jJ7Z4.G1afFr4L2etelPk.9GiG6WB2Nt7gQNGJ5g3TSfbUAtbwwGi', 'poep@poep.com'),
(3, 'Sjaak', '$2y$10$ZKIvgQUYW683rnTSkKX72eGaAoaSI51hVxebiGwM3wnjwmq2DGVWi', 'sjaak@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bundle_info`
--
ALTER TABLE `bundle_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_id` (`group_id`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group` (`group`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `item_id`
--
ALTER TABLE `item_id`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_group` (`item_group`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tb_login`
--
ALTER TABLE `tb_login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `user_password` (`user_password`);

--
-- Indexes for table `tb_users`
--
ALTER TABLE `tb_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `user_password` (`user_password`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bundle_info`
--
ALTER TABLE `bundle_info`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `item_id`
--
ALTER TABLE `item_id`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_login`
--
ALTER TABLE `tb_login`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_users`
--
ALTER TABLE `tb_users`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bundle_info`
--
ALTER TABLE `bundle_info`
  ADD CONSTRAINT `bundle_info_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `history`
--
ALTER TABLE `history`
  ADD CONSTRAINT `history_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `item_id` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `item_id`
--
ALTER TABLE `item_id`
  ADD CONSTRAINT `item_id_ibfk_1` FOREIGN KEY (`item_group`) REFERENCES `groups` (`group`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

/* INITIAL RELEASE */