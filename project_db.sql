-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 30, 2025 at 05:09 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

DROP TABLE IF EXISTS `donors`;
CREATE TABLE IF NOT EXISTS `donors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `gender` varchar(100) DEFAULT NULL,
  `created_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `donors`
--

INSERT INTO `donors` (`id`, `name`, `email`, `contact`, `blood_group`, `gender`, `created_date`, `status`) VALUES
(31, 'isha', 'isha@gmailcom', '7469853654', 'AB+', 'Female', '2025-07-20 18:14:42', 'approved'),
(35, 'rakesh', 'rakesh@gmail.com', '7440882579', 'O-', 'Male', '2025-07-20 18:40:06', 'pending'),
(25, 'Pawan', 'pawan@gmail.com', '9856458752', 'O+', 'Male', '2025-07-20 17:45:57', 'approved'),
(39, 'sanvi', 'sanvi@gmail.com', '789456123', 'A-', 'Female', '2025-09-20 11:47:45', 'approved'),
(27, 'manisha', 'manisha@gmail.com', '7469853654', 'AB+', 'Female', '2025-07-20 17:56:41', 'approved'),
(37, 'Samayra', 'samayra@gmail.com', '8564595652', 'A+', 'Female', '2025-07-26 09:13:13', 'pending'),
(38, 'sona', 'sona@gmail.com', '9975645752', 'O+', 'Female', '2025-07-26 12:47:56', 'approved'),
(32, 'isha', 'isha@gmailcom', '7440882579', 'AB-', 'Female', '2025-07-20 18:24:38', 'approved'),
(33, 'riya', 'riya@123', '785698542', 'AB-', 'Female', '2025-07-20 18:29:04', 'approved'),
(36, 'pranjali', 'pranjali@gmail.com', '9527510754', 'B+', 'Female', '2025-07-21 12:19:36', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

DROP TABLE IF EXISTS `units`;
CREATE TABLE IF NOT EXISTS `units` (
  `id` int NOT NULL AUTO_INCREMENT,
  `blood_group` varchar(5) DEFAULT NULL,
  `quantity` int DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blood_group` (`blood_group`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `blood_group`, `quantity`, `updated_at`) VALUES
(1, 'A-', 0, '2025-07-26 07:18:25'),
(2, 'A+', 0, '2025-07-26 07:18:25'),
(3, 'AB-', 2, '2025-07-26 07:18:25'),
(4, 'AB+', 3, '2025-07-26 07:18:25'),
(5, 'B-', 0, '2025-07-26 07:18:25'),
(6, 'B+', 1, '2025-07-26 07:18:25'),
(7, 'O-', 0, '2025-07-26 07:18:25'),
(8, 'O+', 1, '2025-07-26 07:18:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(6, 'Rakesh', 'rakesh@gmail.com', '$2y$10$H5QqwPUk1C543SZvb02sSeyU5jq3N.YIRBabt8n/B6vvUg4CQEt2K'),
(2, 'neha123', 'neha@gmail.com', '$2y$10$wTnk1viLoGsfZfijArXtCedLbeLVCYEU8REX4nJF0.5Ds0W.Ka59W'),
(5, 'sona', 'sona@gmail.com', '$2y$10$y3qGivfwTWqNcnkDkMLFwO0NA0wqklbHbCnol.gxq0QirnssBjP5m'),
(7, 'admin', 'admin@gmail.com', '$2y$10$a51oQrUSrryIWuwvX5Gd2esInPJtQ/OrgxYKBsGrf9nVjGRtfI5hy'),
(8, 'reva', 'reva@gmail.com', '$2y$10$Ztf7FZZz6zB6NnMsoIFzeODyJwcdeYg5DidQw5Bt0ZwmgSnbKyzv2'),
(9, 'user', 'user@gmail.com', '$2y$10$lDz1bhwrttJjJSWS7eD0kO5cg7N7FGATDPTjtFduEdzb/eU6y95oi');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
