-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 10, 2023 at 03:44 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_tabulation`
--

-- --------------------------------------------------------

--
-- Table structure for table `t_candidates`
--

CREATE TABLE `t_candidates` (
  `ct_id` int(11) NOT NULL,
  `ct_number` int(1) NOT NULL,
  `ct_name` varchar(120) NOT NULL,
  `ct_gender` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_candidates`
--

INSERT INTO `t_candidates` (`ct_id`, `ct_number`, `ct_name`, `ct_gender`) VALUES
(9, 5, 'BSBA', 'Female'),
(11, 6, 'HM', 'Female'),
(13, 7, 'IT', 'Female');

-- --------------------------------------------------------

--
-- Table structure for table `t_criteria`
--

CREATE TABLE `t_criteria` (
  `ct_id` int(11) NOT NULL,
  `ct_idround` int(11) NOT NULL,
  `ct_name` varchar(120) NOT NULL,
  `ct_points` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_criteria`
--

INSERT INTO `t_criteria` (`ct_id`, `ct_idround`, `ct_name`, `ct_points`) VALUES
(1, 1, 'Appreciation of Fashion Trends', 25),
(2, 1, 'Sample 2', 25);

-- --------------------------------------------------------

--
-- Table structure for table `t_points`
--

CREATE TABLE `t_points` (
  `pt_id` int(11) NOT NULL,
  `pt_candidate` int(1) NOT NULL,
  `pt_rounds` int(1) NOT NULL,
  `pt_criteria` int(1) NOT NULL,
  `pt_points` int(3) NOT NULL,
  `pt_judgeid` int(1) NOT NULL,
  `pt_categories` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_points`
--

INSERT INTO `t_points` (`pt_id`, `pt_candidate`, `pt_rounds`, `pt_criteria`, `pt_points`, `pt_judgeid`, `pt_categories`) VALUES
(1, 1, 1, 1, 30, 1, 'Female'),
(2, 1, 1, 2, 25, 1, 'Female'),
(3, 1, 1, 3, 15, 1, 'Female'),
(4, 1, 1, 4, 15, 1, 'Female'),
(5, 1, 1, 5, 10, 1, 'Female'),
(6, 2, 1, 5, 95, 1, 'Female'),
(7, 1, 1, 5, 80, 2, 'Female'),
(8, 2, 1, 5, 75, 2, 'Female');

-- --------------------------------------------------------

--
-- Table structure for table `t_rounds`
--

CREATE TABLE `t_rounds` (
  `rd_id` int(11) NOT NULL,
  `rd_spot` int(1) NOT NULL,
  `rd_name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_rounds`
--

INSERT INTO `t_rounds` (`rd_id`, `rd_spot`, `rd_name`) VALUES
(1, 1, 'Round One'),
(2, 2, 'Round Two');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_candidates`
--
ALTER TABLE `t_candidates`
  ADD PRIMARY KEY (`ct_id`);

--
-- Indexes for table `t_criteria`
--
ALTER TABLE `t_criteria`
  ADD PRIMARY KEY (`ct_id`),
  ADD KEY `ct_idround` (`ct_idround`);

--
-- Indexes for table `t_points`
--
ALTER TABLE `t_points`
  ADD PRIMARY KEY (`pt_id`);

--
-- Indexes for table `t_rounds`
--
ALTER TABLE `t_rounds`
  ADD PRIMARY KEY (`rd_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `t_candidates`
--
ALTER TABLE `t_candidates`
  MODIFY `ct_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `t_criteria`
--
ALTER TABLE `t_criteria`
  MODIFY `ct_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `t_points`
--
ALTER TABLE `t_points`
  MODIFY `pt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `t_rounds`
--
ALTER TABLE `t_rounds`
  MODIFY `rd_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
