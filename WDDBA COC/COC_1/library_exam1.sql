-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2026 at 02:29 PM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 8.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- [NOTE] This dump never creates or selects the database library_exam1.
--        Does an import into an empty server work without extra manual steps?
--
-- Database: `library_exam1`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

-- [NOTE] admin: one predefined administrator. password is varchar(250) because password_hash() output
--        (60 characters for bcrypt) is longer than the exam paper's varchar(50).
-- [OPEN E8] DEFAULT CHARSET=latin1 cannot store Amharic letters. Which charset should both tables declare?
CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(3, 'libadmin', '$2y$10$rU41NKMHgWlq9NsZr/JfWeCG0d3s9Du3siw60kv2PITBCX0wyltYe');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

-- [NOTE] members: the exam paper's Table 1 is the specification.
-- [OPEN E6] Compare the registration-time column with Table 1: its TYPE (TIMESTAMP vs DATETIME) differs in
--           range, time-zone behaviour and size. (The spelling of the column name is waived.)
CREATE TABLE `members` (
  `member_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `registerd_at` timestamp NOT NULL DEFAULT current_timestamp() 
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- [OPEN N2] The next line is meant as a comment. In SQL, what must follow the two dashes?
--           Does the line below follow that rule? Test it: import this file into an empty server.
--           A personal note should not travel inside a submission file anyway.
--Iam Sorry For this timestamp i only know this i dont know about other so we can discuss about it letter!
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `full_name`, `email`, `phone`, `registerd_at`) VALUES
(1, 'abebe kebede', 'abe@example.com', '0977215010', '2026-11-06 15:13:32'),
(3, 'alex ababu', 'ale@example.com', '0908939368', '2026-11-06 15:26:34'),
(8, 'mohammed amin ahmed', 'aminu@example.com', '0908939333', '2026-11-09 11:46:57'),
(9, 'mekdes abeeb', 'mekdi@example.com', '0909852514', '2026-11-09 11:48:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `members`
--
-- [NOTE] UNIQUE keys on email and phone: the database itself refuses duplicates, even when two requests
--        race each other (the PHP SELECT check alone cannot guarantee that).
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
