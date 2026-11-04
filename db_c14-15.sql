-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 04, 2026 at 01:54 PM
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

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `group`, `special_notes`) VALUES
(1, 'Kabels', 'HDMI tot USB kabels'),
(2, 'Monitors', 'Beelschermen groot en klein'),
(3, 'testgroep', 'blah blah blah'),
(6, 'swords', '\"melee\" range of 15 meter');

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
  `return_condition` enum('slecht','beschadigd','matig','goed') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `student_id`, `item_id`, `datetime_loan`, `datetime_return`, `datetime_returnby`, `return_condition`) VALUES
(8, 132456, 1, '2026-10-06 14:40:32', '2026-10-08 14:40:18', '2026-10-06 12:40:18', 'slecht'),
(44, 111222, 4, '2026-10-08 11:34:45', '2026-10-14 13:02:00', '2026-10-16 11:34:00', 'goed'),
(46, 99, 1, '2026-10-12 12:53:19', '2026-10-22 13:03:00', '2026-10-19 12:53:00', 'beschadigd'),
(47, 515610, 2, '2026-10-12 13:04:26', '2026-10-14 14:06:00', '2026-10-15 13:04:00', 'goed'),
(48, 1435, 4, '2026-10-12 13:12:41', '2026-10-22 13:12:00', '2026-10-22 13:12:00', 'matig'),
(49, 98765, 1, '2026-10-12 13:14:09', '2026-10-17 14:06:00', '2026-10-22 13:14:00', 'goed'),
(50, 529700, 2, '2026-10-15 10:09:00', '2026-10-16 10:10:00', '2077-07-23 01:08:00', 'goed'),
(51, 10, 1, '2026-10-26 09:47:48', '2026-10-28 09:47:00', '2026-10-29 09:47:00', 'goed'),
(52, 12367, 2, '2026-10-26 13:11:51', '2026-10-30 01:01:00', '2026-10-28 13:11:00', 'goed'),
(53, 666666, 1, '2026-10-26 15:00:02', '2026-10-23 15:07:00', '2026-10-28 14:59:00', 'goed'),
(54, 777, 2, '2026-10-26 15:00:07', '2026-10-30 15:07:00', '2026-11-05 15:00:00', 'matig'),
(55, 12345, 4, '2026-10-27 11:12:17', NULL, '2026-10-24 11:12:00', NULL),
(56, 54, 1, '2026-10-27 11:12:21', NULL, '2026-10-23 11:12:00', NULL),
(57, 9999999, 2, '2026-10-27 11:12:27', NULL, '2026-10-30 11:12:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(250) NOT NULL,
  `item_name` varchar(250) NOT NULL,
  `img_name` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `item_name`, `img_name`) VALUES
(1, 'HDMI kabel', 'HDMI-cable.png'),
(2, 'SATA kabel', 'SATA-cable.png'),
(3, 'Display Port kabel', 'Display-cable.png'),
(4, 'USB-A kabel', 'USB_A-cable.png'),
(5, 'USB-C kabel', 'USB_C-cable.png'),
(6, 'micro-USB kabel', 'micro_USB-cable.png'),
(7, 'Ethernet kabel', 'ethernet-cable.png'),
(8, 'Reguliere monitor', 'monitor-regular.png'),
(9, 'Ultrawide monitor', 'monitor-ultrawide.png'),
(10, 'Keyboard', 'keyboard.png'),
(11, 'Muis', 'mouse.png'),
(12, 'USB-stick 16GB', 'USB_drive.png'),
(13, 'Koptelefoon', 'headset.png'),
(14, 'AC adapter', 'AC-adapter.png');

-- --------------------------------------------------------

--
-- Table structure for table `item_id`
--

CREATE TABLE `item_id` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(80) NOT NULL,
  `item_group` varchar(255) DEFAULT NULL,
  `loan_status` bigint(20) NOT NULL DEFAULT '0',
  `location` varchar(30) DEFAULT NULL,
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
(1, 'kabel 1', 'swords', 1, 'Maastricht', 'test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Kabel 2', 'Monitors', 1, 'Maastricht', 'test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Test: 11:01', 'Kabels', 1, 'Maastricht', 'test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 'test 10.06', 'Kabels', 0, 'Maastricht', 'USB kabel', 'Goed', NULL, NULL, NULL, '', NULL, NULL, NULL),
(15, 'y9u', 'Kabels', 0, 'ttg', 'sdf', 'sg', NULL, NULL, NULL, 'fdh', NULL, NULL, NULL);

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
(1, 'Sjaak', '$2y$10$GFZCL/10OjyVSMejL0NL3u.mnBPNebOi5/6vSDX9F/LfKM9XvXAtG', 'sjaakisdesjaak@outlook.com');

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
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_id`
--
ALTER TABLE `item_id`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_group` (`item_group`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tb_users`
--
ALTER TABLE `tb_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `item_id`
--
ALTER TABLE `item_id`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tb_users`
--
ALTER TABLE `tb_users`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
