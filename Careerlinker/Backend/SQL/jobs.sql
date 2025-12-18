-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 16, 2024 at 10:12 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jobs`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `FullName` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Number` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Email` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `FullName`, `Number`, `Email`, `username`, `password`, `created_at`) VALUES
(1, 'Aviraj Kumar', '9162686717', 'A@gmail.com', 'admin', 'admin', '2024-10-16 08:33:42');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `id` int NOT NULL,
  `companyname` varchar(255) NOT NULL,
  `Status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`id`, `companyname`, `Status`, `created_at`) VALUES
(1, 'Texttaile', 1, '2024-10-18 11:28:40'),
(4, 'Google', 1, '2024-10-18 11:37:32');

-- --------------------------------------------------------

--
-- Table structure for table `createjob`
--

CREATE TABLE `createjob` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `company_id` int NOT NULL,
  `experience_id` int NOT NULL,
  `designation_id` int NOT NULL,
  `vacancies` int NOT NULL,
  `job_address` varchar(255) NOT NULL,
  `url` longtext NOT NULL,
  `job_timing` varchar(100) NOT NULL,
  `salary` decimal(10,2) NOT NULL,
  `communication_skill` varchar(255) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `job_type` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `apply` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `createjob`
--

INSERT INTO `createjob` (`id`, `user_id`, `company_id`, `experience_id`, `designation_id`, `vacancies`, `job_address`, `url`, `job_timing`, `salary`, `communication_skill`, `qualification`, `job_type`, `created_at`, `updated_at`, `apply`) VALUES
(1, 1, 1, 1, 1, 10, 'Job Address *', '', 'Job Timing *', 10000.00, 'Communication Skill *', 'Qualification *', 'Job Type *', '2024-10-18 13:08:25', '2024-10-29 07:55:39', 0),
(6, 2, 4, 1, 2, 2, 'Job Address *', 'http://localhost/JobPortal/admin/createjob.php', 'Job Timing *', 10.00, 'Job Timing *', 'Job Timing *', 'Job Timing *', '2024-10-18 14:56:14', '2024-10-29 07:37:11', 0),
(7, 1, 4, 3, 1, 3, 'Malaysia is a Southeast Asian country occupying parts of the Malay Peninsula and the island of Borneo. It\'s known for its beaches, rainforests and mix of Malay,', 'https://maps.app.goo.gl/UMrHW7ssVKL54PL5A', 'Job Timin', 50000.00, 'Job TiminJob TiminJob TiminJob Timin', '10', 'fullTime , partTime', '2024-10-19 05:18:58', '2024-10-29 07:55:43', 1),
(9, 2, 4, 1, 1, 93478, 'skdjvk', 'http://localhost/JobPortal/admin/createjob.php', 'kdjvs', 98364.00, 'iugdfui', 'ajdgh', 'ksjdbh', '2024-10-19 05:28:42', '2024-10-29 07:55:46', 1),
(11, 2, 4, 1, 2, 748, 'i34utyiu', 'http://localhost/JobPortal/admin/createjob.php', 'kdfjhj', 876732.00, 'jijfss', 'sdhigfiu', 'ksdg', '2024-10-19 05:29:24', '2024-10-29 07:55:51', 0),
(12, 1, 4, 1, 1, 87443, 'erkihui', 'http://localhost/JobPortal/admin/createjob.php', 'sjigfisu', 34565.00, '5344', 'aergaaer', 'regtr', '2024-10-19 05:29:44', '2024-10-29 07:55:53', 0),
(13, 1, 4, 3, 2, 3, 'Job Address', 'http://localhost/JobPortal/admin/createjob.php', 'Job Timing', 20000.00, 'Communication Skill', 'Qualification', 'Job Type', '2024-10-19 05:56:16', '2024-10-29 07:55:55', 0),
(14, 2, 4, 1, 2, 23, 'Job Address *', 'http://localhost/JobPortal/HR/createjob.php', 'Job Timing *', 1000.00, 'Skills *', 'Qualification *', 'Job Type *', '2024-10-19 09:49:45', '2024-10-29 07:55:57', 0),
(15, 2, 1, 1, 1, 32, '23423', 'http://localhost/JobPortal/hr/createjob.php', '3erw', 312423.00, '32', '23', '32', '2024-10-29 07:17:14', '2024-10-29 07:56:01', 0),
(16, 1, 1, 1, 1, 23, '32', 'http://localhost/JobPortal/hr/createjob.php', 'Job Timing *', 12123.00, 'Skills *', 'Qualification *', 'Job Type *', '2024-10-29 07:18:01', '2024-10-29 07:35:06', 0),
(17, 1, 4, 1, 1, 32453, 'Job Address *', 'http://localhost/JobPortal/hr/createjob.php', 'Job Timing *', 1200.00, 'Skills *', 'Qualification *', 'Job Type *', '2024-10-29 07:24:43', '2024-10-29 07:24:43', 0),
(18, 1, 1, 3, 2, 2, 'Job Address *', 'http://localhost/JobPortal/hr/createjob.php', 'Job Timing *', 1000.00, 'Skills *', 'Qualification *', 'Job Type *', '2024-10-30 10:44:34', '2024-10-30 10:44:34', 0);

-- --------------------------------------------------------

--
-- Table structure for table `hrusers`
--

CREATE TABLE `hrusers` (
  `id` int NOT NULL,
  `StudentId` varchar(255) NOT NULL,
  `FullName` varchar(255) NOT NULL,
  `MobileNumber` varchar(15) NOT NULL,
  `EmailId` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `Status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hrusers`
--

INSERT INTO `hrusers` (`id`, `StudentId`, `FullName`, `MobileNumber`, `EmailId`, `Password`, `dob`, `Status`, `created_at`) VALUES
(1, 'PTC002', 'Abhiraj kumar', '7493901912', 'Abhiraj@gmail.com', '1234', '2024-10-18', 1, '2024-10-18 10:26:30'),
(2, 'PTC003', 'Jaya Yadev', '7493901913', 'A@gmail.com', '12345', '2024-10-07', 1, '2024-10-18 10:27:25'),
(3, 'PTC005', 'Abhiraj kuma', '9162686717', 'Abb@gmail.com', '1234', '2024-10-29', 0, '2024-10-30 10:57:46');

-- --------------------------------------------------------

--
-- Table structure for table `joblist`
--

CREATE TABLE `joblist` (
  `id` int NOT NULL,
  `jobname` varchar(255) NOT NULL,
  `Status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `joblist`
--

INSERT INTO `joblist` (`id`, `jobname`, `Status`, `created_at`) VALUES
(1, 'Web developer', 1, '2024-10-18 11:20:38'),
(2, 'Technician', 1, '2024-10-18 14:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` int NOT NULL,
  `job_id` int NOT NULL,
  `user_id` int NOT NULL,
  `hr_id` int NOT NULL,
  `apply` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `job_id`, `user_id`, `hr_id`, `apply`, `created_at`) VALUES
(43, 7, 1, 1, 1, '2024-10-29 11:49:07'),
(44, 14, 1, 2, 1, '2024-10-29 11:49:09'),
(45, 11, 1, 2, 1, '2024-10-29 11:49:17'),
(46, 7, 5, 1, 1, '2024-10-30 10:49:28'),
(47, 1, 5, 1, 1, '2024-10-30 10:49:38'),
(48, 15, 5, 2, 1, '2024-10-30 10:49:41'),
(49, 16, 5, 1, 1, '2024-10-30 10:49:44');

-- --------------------------------------------------------

--
-- Table structure for table `tblcategory`
--

CREATE TABLE `tblcategory` (
  `id` int NOT NULL,
  `CategoryName` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Status` tinyint(1) NOT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcategory`
--

INSERT INTO `tblcategory` (`id`, `CategoryName`, `Status`, `CreationDate`, `UpdationDate`) VALUES
(1, 'Fresher', 1, '2024-10-17 05:46:24', '2024-10-17 05:55:56'),
(3, '2+exprence', 1, '2024-10-17 08:55:00', '2024-10-17 08:55:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `StudentId` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `dob` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `FullName` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `MobileNumber` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `EmailId` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Status` tinyint NOT NULL DEFAULT '1',
  `Status1` int NOT NULL,
  `hidden` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `StudentId`, `dob`, `FullName`, `MobileNumber`, `EmailId`, `Password`, `Status`, `Status1`, `hidden`) VALUES
(1, 'PTC0016', '2024-10-16', 'Abhiraj kumar', '9162686717', 'Abhiraj12@gmail.coco', 'Abhiraj12@', 1, 2, '1'),
(2, 'PTC0024', '2024-10-15', 'Jaya Yadev', '9218739823', 'Abhirajke12@gmail.com', '1234', 1, 2, '2'),
(4, 'PTC0028', '2024-10-17', 'Abhiraj kumar', '7493901912', 'Abhiraj122@gmail.com', 'Abhiraj', 1, 0, ''),
(5, 'PTC0029', '2024-10-14', 'Jaya Yadev', '7493901922', 'A@gmail.com', 'Abhi', 1, 2, '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `createjob`
--
ALTER TABLE `createjob`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `experience_id` (`experience_id`),
  ADD KEY `designation_id` (`designation_id`);

--
-- Indexes for table `hrusers`
--
ALTER TABLE `hrusers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `StudentId` (`StudentId`);

--
-- Indexes for table `joblist`
--
ALTER TABLE `joblist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblcategory`
--
ALTER TABLE `tblcategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `EmailId` (`EmailId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `createjob`
--
ALTER TABLE `createjob`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `hrusers`
--
ALTER TABLE `hrusers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `joblist`
--
ALTER TABLE `joblist`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `tblcategory`
--
ALTER TABLE `tblcategory`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `createjob`
--
ALTER TABLE `createjob`
  ADD CONSTRAINT `createjob_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company` (`id`),
  ADD CONSTRAINT `createjob_ibfk_2` FOREIGN KEY (`experience_id`) REFERENCES `tblcategory` (`id`),
  ADD CONSTRAINT `createjob_ibfk_3` FOREIGN KEY (`designation_id`) REFERENCES `joblist` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
