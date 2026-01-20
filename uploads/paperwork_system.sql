-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2024 at 10:01 AM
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
-- Database: `paperwork_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `approvals`
--

CREATE TABLE `approvals` (
  `id` int(11) NOT NULL,
  `paperwork_id` int(11) NOT NULL,
  `approved_by` int(11) NOT NULL,
  `action` enum('approved','rejected','forwarded') DEFAULT NULL,
  `comments` text NOT NULL,
  `action_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `paperwork_id` int(11) NOT NULL,
  `previous_status` enum('Submitted') NOT NULL,
  `new_status` enum('Submitted') NOT NULL,
  `change_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `action` varchar(255) DEFAULT NULL,
  `performed_by` varchar(255) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `paperwork_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `status` enum('unread','read') NOT NULL DEFAULT 'unread',
  `sent_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `receiver_id` int(11) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `paperwork`
--

CREATE TABLE `paperwork` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('Pending JHEPP','Approved by JHEPP','Rejected by JHEPP','Forwarded to Finance','Approved by Finance','Rejected by Finance','Forwarded to TPA/TPSA','Approved by TPA/TPSA','Rejected by TPA/TPSA','Forwarded to Director','Approved by Director','Submitted') NOT NULL DEFAULT 'Pending JHEPP',
  `submitted_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `received_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `penganjur_utama` varchar(255) DEFAULT NULL,
  `no_telefon` varchar(20) DEFAULT NULL,
  `department` enum('JKA','JTMK','JP','JKE','JMSK','JKM','JPA') DEFAULT NULL,
  `other_department` varchar(255) NOT NULL,
  `provided_by` varchar(255) DEFAULT NULL,
  `jawatan` varchar(255) DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `reviewed_at` datetime NOT NULL DEFAULT current_timestamp(),
  `remarks` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paperwork`
--

INSERT INTO `paperwork` (`id`, `user_id`, `title`, `file_path`, `status`, `submitted_by`, `created_at`, `updated_at`, `received_time`, `updated_time`, `penganjur_utama`, `no_telefon`, `department`, `other_department`, `provided_by`, `jawatan`, `is_deleted`, `reviewed_at`, `remarks`) VALUES
(10, 1, 'presentation plan', 'uploads/Report Projek 2 web.docx', 'Approved by Director', 0, '2024-10-26 12:33:50', '2024-10-26 12:33:50', '2024-10-26 12:35:58', '2024-10-26 12:33:50', 'JTMK', '01134958756', 'JTMK', '', 'Noria Baun', 'DHP4', 0, '2024-10-26 20:33:50', ''),
(11, 1, 'PROGRAM “SCAMMER & ETHICAL HACKING” ', 'uploads/projek2_Noria_Ellya.zip', 'Forwarded to TPA/TPSA', 0, '2024-10-26 12:53:11', '2024-10-26 12:53:11', '2024-10-26 12:53:11', '2024-10-26 12:53:11', 'CoT', '0189025364', 'JTMK', '', 'Noria Baun', 'DHP6', 0, '2024-10-26 20:53:11', ''),
(12, 1, 'PROGRAM “SCAMMER & ETHICAL HACKING” ', 'uploads/projek2_Noria_Ellya.zip', 'Forwarded to TPA/TPSA', 0, '2024-10-26 13:00:22', '2024-10-26 13:00:22', '2024-10-26 13:00:22', '2024-10-26 13:00:22', 'CoT', '0189025364', 'JTMK', '', 'Noria Baun', 'DHP6', 0, '2024-10-26 21:00:22', ''),
(13, 1, 'Testing', 'uploads/PRACTICAL TASK 1 SMC.pdf', 'Forwarded to TPA/TPSA', 0, '2024-10-26 13:08:22', '2024-10-26 13:08:22', '2024-10-26 13:08:22', '2024-10-26 13:08:22', 'JTMK', '0189025364', 'JTMK', '', 'Noria Baun', 'DHP4', 0, '2024-10-26 21:08:22', ''),
(14, 1, 'Testing', 'uploads/White simple student cv resume.pdf', 'Forwarded to TPA/TPSA', 0, '2024-10-27 11:33:06', '2024-10-27 11:33:06', '2024-10-27 11:33:06', '2024-10-27 11:33:06', 'JTMK', '0189025364', 'JTMK', '', 'Noria Baun', 'DHP4', 0, '2024-10-27 19:33:06', ''),
(15, 1, 'Testing', 'uploads/White simple student cv resume.pdf', 'Forwarded to TPA/TPSA', 0, '2024-10-27 11:34:05', '2024-10-27 11:34:05', '2024-10-27 11:34:05', '2024-10-27 11:34:05', 'JTMK', '0189025364', 'JTMK', '', 'Noria Baun', 'DHP4', 0, '2024-10-27 19:34:05', ''),
(16, 1, 'PROGRAM “SCAMMER & ETHICAL HACKING” ', 'uploads/PBT1 SLIDE PRESENTATION .pdf', 'Forwarded to TPA/TPSA', 0, '2024-10-27 11:39:05', '2024-10-27 11:39:05', '2024-10-27 11:39:05', '2024-10-27 11:39:05', 'CoT', '01134567890', 'JTMK', '', 'Noria Baun', 'DHP6', 0, '2024-10-27 19:39:05', ''),
(18, 1, 'contoh', 'uploads/Case Study Report.docx', '', 0, '2024-10-28 09:03:17', '2024-10-28 09:03:17', '2024-10-28 09:03:17', '2024-10-28 09:03:17', 'JTMK', '0189025364', 'JTMK', '', 'Noria Baun', 'DHP4', 0, '2024-10-28 17:03:17', 'RM200'),
(19, 1, 'presentation plan', 'uploads/White simple student cv resume.pdf', 'Approved by TPA/TPSA', 0, '2024-10-29 06:46:14', '2024-10-29 06:46:14', '2024-10-29 07:07:30', '2024-10-29 06:46:14', 'JTMK', '0189025364', 'JTMK', '', 'Noria Baun', 'DHP4', 0, '2024-10-29 14:46:14', ''),
(20, 1, 'presentation plan', 'uploads/White simple student cv resume.pdf', 'Pending JHEPP', 0, '2024-10-29 07:42:16', '2024-10-29 07:42:16', '2024-10-29 07:42:16', '2024-10-29 07:42:16', 'JTMK', '0189025364', 'JTMK', '', 'Noria Baun', 'DHP4', 0, '2024-10-29 15:42:16', ''),
(21, 1, 'presentation plan', 'uploads/White simple student cv resume.pdf', 'Pending JHEPP', 0, '2024-10-29 07:45:30', '2024-10-29 07:45:30', '2024-10-29 07:45:30', '2024-10-29 07:45:30', 'JTMK', '0189025364', 'JTMK', '', 'Noria Baun', 'DHP4', 0, '2024-10-29 15:45:30', ''),
(22, 1, 'presentation plan', 'uploads/Case Study Report (1).docx', 'Pending JHEPP', 0, '2024-10-29 07:45:41', '2024-10-29 07:45:41', '2024-10-29 07:45:41', '2024-10-29 07:45:41', 'JTMK', '0189025364', 'JKA', '', 'Noria Baun', 'DHP4', 0, '2024-10-29 15:45:41', ''),
(23, 1, 'presentation plan', 'uploads/Case Study Report (1).docx', 'Pending JHEPP', 0, '2024-10-29 07:46:13', '2024-10-29 07:46:13', '2024-10-29 07:46:13', '2024-10-29 07:46:13', 'JTMK', '0189025364', 'JKA', '', 'Noria Baun', 'DHP4', 0, '2024-10-29 15:46:13', ''),
(24, 1, 'presentation plan', 'uploads/Case Study Report (2).docx', 'Pending JHEPP', 0, '2024-10-29 07:46:26', '2024-10-29 07:46:26', '2024-10-29 07:46:26', '2024-10-29 07:46:26', 'JTMK', '0189025364', 'JKA', '', 'Noria Baun', 'DHP4', 0, '2024-10-29 15:46:26', ''),
(25, 1, 'presentation plan', 'uploads/Case Study Report (2).docx', 'Pending JHEPP', 0, '2024-10-29 07:47:21', '2024-10-29 07:47:21', '2024-10-29 07:47:21', '2024-10-29 07:47:21', 'JTMK', '0189025364', 'JKA', '', 'Noria Baun', 'DHP4', 0, '2024-10-29 15:47:21', ''),
(26, 1, 'presentation plan', 'uploads/Case Study Report (1).docx', 'Pending JHEPP', 0, '2024-10-29 07:47:34', '2024-10-29 07:47:34', '2024-10-29 07:47:34', '2024-10-29 07:47:34', 'JTMK', '0189025364', 'JKA', '', 'Noria Baun', 'DHP4', 0, '2024-10-29 15:47:34', ''),
(27, 1, 'presentation plan', 'uploads/Case Study Report (1).docx', 'Pending JHEPP', 0, '2024-10-29 07:49:01', '2024-10-29 07:49:01', '2024-10-29 07:49:01', '2024-10-29 07:49:01', 'JTMK', '0189025364', 'JKA', '', 'Noria Baun', 'DHP4', 0, '2024-10-29 15:49:01', '');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `organizer` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `provided_by` varchar(255) NOT NULL,
  `position` varchar(100) NOT NULL,
  `department` enum('JKA','JTMK','JP','JKE','JMSK','JKM','JPA') NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` text DEFAULT '\'Pending JHEPP\''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `organizer`, `telephone`, `provided_by`, `position`, `department`, `title`, `file_path`, `description`, `status`) VALUES
(1, 1, 'JTMK', '01134958756', 'Noria Baun', 'DHP4', 'JTMK', 'Testing', 'uploadsReport/ProjectReportIPT.docx', 'dut', 'Penidng');

-- --------------------------------------------------------

--
-- Table structure for table `status_log`
--

CREATE TABLE `status_log` (
  `id` int(11) NOT NULL,
  `paperwork_id` int(11) DEFAULT NULL,
  `status` enum('Pending JHEPP','Rejected by JHEPP','Pending Finance','Rejected by Finance','Pending TPA/TPSA','Approved by TPA/TPSA','Approved by Director') DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('Lecturer','JHEPP','Finance','TPA/TPSA','Admin','Director') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Noria Baun', 'noriabaun@gmail.com', '$2y$10$xj4dv2TbKTwnPOsyQWvac.QTzd/y721P6uvYqQtF1uFpv1SwGuJWe', 'Lecturer', '2024-10-19 06:09:52'),
(2, 'Aun', 'noriabaunajan@gmail.com', '$2y$10$hM1mMcnvhEsP/TRRZlV1Q.E/wNGW7AmnfLQYV6RbM1/g77aHSuUDW', 'JHEPP', '2024-10-23 05:11:54'),
(4, 'Jenny', 'contoh@gmail.com', '$2y$10$3i6MJ0b3TUzMzlAJYdGy7eUHs/cZuojR24mCZ79L98BpOLxBvfciC', 'TPA/TPSA', '2024-10-23 07:53:14'),
(6, 'pengarah', 'pengarah@gmail.com', '$2y$10$3yxU.KBWWPyW0uSR978oV.lwy0ug0U1GiXYDsTgDLV6eY4aToDWe.', 'Director', '2024-10-23 08:18:24'),
(9, 'danial', 'maxdanialz@gmail.com', '$2y$10$PqJ7eEmUwR1J83stSvdT4e1V1/n4dYWTUuWk.ntwMnL.QbhHZOn6G', 'Finance', '2024-10-23 11:43:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approvals`
--
ALTER TABLE `approvals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paperwork`
--
ALTER TABLE `paperwork`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `status_log`
--
ALTER TABLE `status_log`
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
-- AUTO_INCREMENT for table `approvals`
--
ALTER TABLE `approvals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `paperwork`
--
ALTER TABLE `paperwork`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `status_log`
--
ALTER TABLE `status_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
