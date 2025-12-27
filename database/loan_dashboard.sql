-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2025 at 03:31 PM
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
-- Database: `loan_dashboard`
--

-- --------------------------------------------------------

--
-- Table structure for table `predictions`
--

CREATE TABLE `predictions` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `annual_income` double DEFAULT NULL,
  `debt_to_income_ratio` double DEFAULT NULL,
  `credit_score` int(11) DEFAULT NULL,
  `loan_amount` double DEFAULT NULL,
  `interest_rate` double DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `marital_status` varchar(20) DEFAULT NULL,
  `education_level` varchar(50) DEFAULT NULL,
  `employment_status` varchar(50) DEFAULT NULL,
  `loan_purpose` varchar(50) DEFAULT NULL,
  `grade_subgrade` varchar(10) DEFAULT NULL,
  `prediction` varchar(20) DEFAULT NULL,
  `approval_probability` double DEFAULT NULL,
  `rejection_probability` double DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `predictions`
--

INSERT INTO `predictions` (`id`, `full_name`, `annual_income`, `debt_to_income_ratio`, `credit_score`, `loan_amount`, `interest_rate`, `gender`, `marital_status`, `education_level`, `employment_status`, `loan_purpose`, `grade_subgrade`, `prediction`, `approval_probability`, `rejection_probability`, `created_at`) VALUES
(316, 'AIME PROVIDENCE', 80000, 0.25, 750, 15000, 7.5, 'Male', 'AKIMANA ALINE', 'Bachelor', 'Employed', 'Personal', 'A3', 'APPROVED', 0.88041972491523, 0.11958027508477, '2025-12-27 14:28:12'),
(317, 'KALISA AUGUST', 50000, 0.35, 680, 20000, 10, 'Female', 'Married', 'Master', 'Self-Employed', 'Business', 'B2', 'APPROVED', 0.63710145956848, 0.36289854043152, '2025-12-27 14:28:12'),
(318, 'FIKIRI', 25000, 0.8, 450, 50000, 18, 'Male', 'Single', 'High School', 'Unemployed', 'Personal', 'E5', 'REJECTED', 0.0011853704338312, 0.99881462956617, '2025-12-27 14:28:12'),
(319, 'MUSABE OLIVIER', 60000, 0.4, 650, 25000, 11, 'Female', 'Single', 'Bachelor', 'Employed', 'Education', 'C3', 'APPROVED', 0.56760842104344, 0.43239157895656, '2025-12-27 14:28:12'),
(320, 'ANGE MARIE', 90000, 0.2, 780, 30000, 6.5, 'Male', 'Married', 'Master', 'Employed', 'Home', 'A2', 'APPROVED', 0.990202046829, 0.0097979531710044, '2025-12-27 14:28:12'),
(321, 'DORINE', 40000, 0.5, 620, 15000, 12, 'Female', 'Divorced', 'Bachelor', 'Self-Employed', 'Personal', 'D1', 'REJECTED', 0.36108604647522, 0.63891395352478, '2025-12-27 14:28:12'),
(322, 'yyyyy', 6, 6, 6, 66, 6, 'Male', 'Single', 'High School', 'Employed', 'Personal', 'A1', 'REJECTED', 0.32837776810866, 0.67162223189134, '2025-12-27 14:28:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `password`) VALUES
(1, 'Mukesha', 'ericmukesha6@gmail.com', '0788714445', '$2y$10$dWZhAK4HKJnP8/Kk/3Zf9.TW69GaUJsc9JBIFxRgtIZIp4KZ9vWx.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `predictions`
--
ALTER TABLE `predictions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `predictions`
--
ALTER TABLE `predictions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=323;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
