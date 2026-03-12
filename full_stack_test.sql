-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2026 at 05:30 AM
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
-- Database: `full_stack_test`
--

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `tab_title` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `link_text` varchar(100) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `slider_image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_delete` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `tab_title`, `title`, `description`, `link_text`, `link_url`, `slider_image`, `status`, `created_at`, `updated_at`, `is_delete`) VALUES
(1, 'Learning', 'Digital Learning Infrastructure', 'Usability enhancement and Training for Transaction Portal for Customers', 'Learn More', 'https://www.google.com/', '1773067910.jpg', 1, '2026-03-09 14:46:12', '2026-03-12 04:27:33', 0),
(2, 'jnjnjn', 'jnjnjn', 'jnjnjnjn', 'njnjnjn', 'jnjnjnjn', '1773067737.jpg', 1, '2026-03-09 14:48:57', '2026-03-09 14:49:01', 1),
(3, 'Technology', 'Technology', 'Usability enhancement and Training for Transaction Portal for Customers', 'Learn More', 'https://www.google.com/', '1773289531.jpg', 1, '2026-03-12 04:24:21', '2026-03-12 04:27:14', 0),
(4, 'Communication', 'Communication', 'Usability enhancement and Training for Transaction Portal for Customers', 'Learn More', 'https://www.google.com/', '1773289591.jpg', 1, '2026-03-12 04:26:31', '2026-03-12 04:27:39', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
