-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 23, 2026 at 08:55 AM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 8.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Dessei_General_Hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `Admins`
--

CREATE TABLE `Admins` (
  `Id` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(250) NOT NULL,
  `Reg_Date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `Admins`
--

INSERT INTO `Admins` (`Id`, `Username`, `Email`, `Password`, `Reg_Date`) VALUES
(2, 'aminu', 'aminu@example.com', '$2y$10$ZpI1xklo.B65UtIYJN.qBeJ5MEVPPJid34hGNc7XtXxju7ziIwjW2', '2026-09-18 14:17:54');

-- --------------------------------------------------------

--
-- Table structure for table `Appointments`
--

CREATE TABLE `Appointments` (
  `P_CardNo` varchar(20) DEFAULT 'New',
  `P_Name` varchar(70) NOT NULL,
  `Specialities` varchar(50) DEFAULT 'General Practitioner ',
  `Description` text NOT NULL,
  `Reg_Date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `Appointments`
--

INSERT INTO `Appointments` (`P_CardNo`, `P_Name`, `Specialities`, `Description`, `Reg_Date`) VALUES
('2587', 'Mohammefamin Ahmed', 'dental', 'Hey', '2026-09-19 06:27:30'),
('25805', 'yehsidh jervrjdh', 'eiehej', 'iehedidu', '2026-09-19 11:47:55'),
('2003', 'mohammed', '', 'error', '2026-09-19 15:10:39'),
('0', 'Mohammed', '', 'error', '2026-09-19 17:05:39');

-- --------------------------------------------------------

--
-- Table structure for table `Doctors`
--

CREATE TABLE `Doctors` (
  `D_Id` int(11) NOT NULL,
  `D_Name` varchar(80) NOT NULL,
  `D_Email` varchar(70) NOT NULL,
  `D_PhoneNo` int(13) NOT NULL,
  `D_Specialization` varchar(50) NOT NULL,
  `Reg_Date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `Doctors`
--

INSERT INTO `Doctors` (`D_Id`, `D_Name`, `D_Email`, `D_PhoneNo`, `D_Specialization`, `Reg_Date`) VALUES
(1, 'Mohammedamin Ahmed', 'mohdamin2@gmail.com', 908939368, 'Internal Medicine', '2026-09-20 06:46:47'),
(2, 'Mahlet Kebede', 'mahi@example.com', 989908765, 'Dental Medicine', '2026-09-20 06:46:47'),
(3, 'Yalew Belete', 'yalew@example.com', 987654321, 'Surgeon', '2026-09-20 06:46:47'),
(4, 'Misrak Habtamu', 'misrakk@example.com', 987654334, 'Gaynacology', '2026-09-20 06:46:47');

-- --------------------------------------------------------

--
-- Table structure for table `Employees`
--

CREATE TABLE `Employees` (
  `E_Id` int(11) NOT NULL,
  `E_Name` varchar(70) NOT NULL,
  `E_Email` varchar(50) NOT NULL,
  `E_PhoneNo` int(13) NOT NULL,
  `Department` varchar(60) NOT NULL,
  `Reg_Date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `Patients`
--

CREATE TABLE `Patients` (
  `P_Id` int(11) NOT NULL,
  `P_CardNo` int(20) NOT NULL,
  `P_Name` varchar(70) NOT NULL,
  `P_Email` varchar(50) DEFAULT NULL,
  `P_PhoneNo` int(14) NOT NULL,
  `Reg_Date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `Patients`
--

INSERT INTO `Patients` (`P_Id`, `P_CardNo`, `P_Name`, `P_Email`, `P_PhoneNo`, `Reg_Date`) VALUES
(12, 25741, 'Mohammed', '', 980808080, '2026-09-19 06:43:35'),
(13, 25809, 'Deressa Nure', '', 914600273, '2026-09-19 13:47:53'),
(15, 20174, 'Bamlak Melkamu Abebe', 'bam@example.com', 908582134, '2026-09-21 05:58:37'),
(16, 147203, 'Mohammedamin Ahmed', '', 908939368, '2026-09-21 06:25:26'),
(17, 140863, 'Abebe Kebede', '', 990856321, '2026-09-21 06:27:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Admins`
--
ALTER TABLE `Admins`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `Appointments`
--
ALTER TABLE `Appointments`
  ADD UNIQUE KEY `P_CardNo` (`P_CardNo`);

--
-- Indexes for table `Doctors`
--
ALTER TABLE `Doctors`
  ADD PRIMARY KEY (`D_Id`),
  ADD UNIQUE KEY `D_Email` (`D_Email`),
  ADD UNIQUE KEY `D_PhoneNo` (`D_PhoneNo`);

--
-- Indexes for table `Employees`
--
ALTER TABLE `Employees`
  ADD PRIMARY KEY (`E_Id`),
  ADD UNIQUE KEY `E_Email` (`E_Email`),
  ADD UNIQUE KEY `E_PhoneNo` (`E_PhoneNo`);

--
-- Indexes for table `Patients`
--
ALTER TABLE `Patients`
  ADD PRIMARY KEY (`P_Id`),
  ADD UNIQUE KEY `P_CardNo` (`P_CardNo`),
  ADD UNIQUE KEY `P_PhoneNo` (`P_PhoneNo`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Admins`
--
ALTER TABLE `Admins`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Doctors`
--
ALTER TABLE `Doctors`
  MODIFY `D_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Employees`
--
ALTER TABLE `Employees`
  MODIFY `E_Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Patients`
--
ALTER TABLE `Patients`
  MODIFY `P_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
