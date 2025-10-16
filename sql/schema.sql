-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2025 at 01:38 PM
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
-- Database: `tms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `created_at`) VALUES
(2, 'admin', 'password', '2025-01-29 16:30:25');

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `leave_type` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leaves`
--

INSERT INTO `leaves` (`id`, `user_id`, `username`, `email`, `leave_type`, `start_date`, `end_date`, `reason`, `status`, `created_at`) VALUES
(1, 2, 'Anisha', 'aneeshaa2005@gmail.com', 'Sick Leave', '2025-02-18', '2025-02-19', 'Due to high fever and cold', 'Rejected', '2025-02-19 06:02:59'),
(2, 2, 'Anisha', 'aneeshaa2005@gmail.com', 'Sick Leave', '2025-02-18', '2025-02-19', 'High fever and cold', 'Approved', '2025-02-19 06:12:55'),
(3, 2, 'Anisha', 'aneeshaa2005@gmail.com', 'Sick Leave', '2025-03-09', '2025-03-10', 'Fever', 'Pending', '2025-03-09 11:49:45'),
(4, 8, '123', 'alisha12@gmail.com', 'Sick Leave', '2025-03-28', '2025-03-20', 'fever', 'Pending', '2025-03-19 04:16:26');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Not Started'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `description`, `start_date`, `end_date`, `status`) VALUES
(1, 2, 'task example 2', '2025-03-05', '2025-03-07', 'Completed'),
(3, 2, 'task 2(prepare presentation for next meeting)', '2025-02-14', '2025-02-27', 'Pending'),
(5, 3, 'Task 1 Documentation', '2025-03-02', '2025-03-01', 'In Progress'),
(6, 2, 'Prsentation', '2025-03-01', '2025-02-28', 'In Progress'),
(8, 4, 'abc', '2025-03-05', '2025-03-27', 'not started'),
(9, 3, 'make presentation on topic web development', '2025-03-06', '2025-03-06', 'not started'),
(10, 7, 'Prepare a report on E-commerce website', '2025-03-20', '2025-03-29', 'not started'),
(11, 6, 'Prepare a presentation on topic E-commerce', '2025-03-20', '2025-04-04', 'not started');

-- --------------------------------------------------------

--
-- Table structure for table `todo_list`
--

CREATE TABLE `todo_list` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `todo_list`
--

INSERT INTO `todo_list` (`id`, `user_id`, `title`, `description`, `status`, `created_at`) VALUES
(2, 2, 'Presentation', NULL, 'completed', '2025-03-04 15:17:25'),
(3, 2, 'Report', NULL, 'completed', '2025-03-04 15:20:53'),
(4, 2, 'Edit images', NULL, 'completed', '2025-03-05 02:47:53'),
(5, 5, 'Documentation', NULL, 'completed', '2025-03-06 01:35:33'),
(6, 2, 'Check assignment', NULL, 'pending', '2025-03-19 15:30:12'),
(7, 8, 'Prepare Presentation', NULL, 'completed', '2025-03-19 04:14:37'),
(8, 8, 'Submit report', NULL, 'pending', '2025-03-19 04:15:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `mobile`, `reset_token`, `reset_expiry`) VALUES
(2, 'Anisha', 'aneeshaa2005@gmail.com', '$2y$10$C9LiDMhNLpxmoPRv.Pk1juqE/PEdzO7qYi4Mu9xlkRSbGmbNlxDPm', '9860561562', '44f4939f9af86f64376ca63cebb35b86abea1765526bffc04fd88152e9f72b75a83363630da3655d270002c92587e9b86fb2', '2025-03-12 04:40:13'),
(3, 'padam', 'padamgtmgr567@gmail.com', '$2y$10$/Wpl7o/SVRrDnxMA.B4V1eLNRfrSzJfaKqlu5iSUEDqp4Q0OJrV6O', '9803819575', NULL, NULL),
(4, 'helolo', 'yoneesha2005@gmail.com', '$2y$10$qbYrsx5vS.KFhyk5Ze9iEujDzd7YWSZy7OzIG0vJaCsIOt83Feseu', '9860477400', NULL, NULL),
(5, 'Priya', 'priyakarki456@gmail.com', '$2y$10$plplDIcM0PWFYzqXTfm9Q.nK/Mu0IyqdQlE59iWtqfATgMySrTxyC', '9867675104', NULL, NULL),
(6, 'anmol', 'anmol@gmail.com', '$2y$10$/2.yoYDW2BhKK1oLZex3OO/vCXlCsDapKBWZIBCSD0SYTi/.Xcg6y', '9998887776', NULL, NULL),
(7, 'sukritya', 'sukritya@gmail.com', '$2y$10$YOSat4.ECzf2dmFovJGTzOF0Fk6VWfnrGJmf3doU4qqRdLIsY7d2e', '4446667778', NULL, NULL),
(8, '123', 'alisha12@gmail.com', '$2y$10$ycgMe0UHRcdU.IE/ZWLDWeM9vaBDrED9qqUj8gSUMaXO.9psv5qPy', 'abcd', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `todo_list`
--
ALTER TABLE `todo_list`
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
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `todo_list`
--
ALTER TABLE `todo_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `leaves`
--
ALTER TABLE `leaves`
  ADD CONSTRAINT `leaves_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
