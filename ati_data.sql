-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2025 at 10:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ati_data`
--

-- --------------------------------------------------------

--
-- Table structure for table `log_in`
--

CREATE TABLE `log_in` (
  `id` int(11) NOT NULL,
  `Fname` varchar(15) NOT NULL,
  `Lname` varchar(10) NOT NULL,
  `Email` varchar(39) NOT NULL,
  `Dob` date NOT NULL,
  `Cpass` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_in`
--

INSERT INTO `log_in` (`id`, `Fname`, `Lname`, `Email`, `Dob`, `Cpass`) VALUES
(14, 'vithurshanan', 'N', 'wwwvithurshanan0001@', '2025-06-19', '22222'),
(15, 'murshi', 'begum', 'murshi13@gmail.com', '2025-06-25', '123'),
(16, 'flory', 'jennifer', '0@gmail.com', '2025-06-20', '12345'),
(17, 'vithu', 'vithu', 'wwwvithurshanan0001@', '2025-06-10', '1234'),
(18, 'vithurshanan', 'N', 'wwwvithurshanan0001@', '2025-06-09', '12345'),
(19, 'vithurshanan', 'N', 'wwwvithurshanan0001@gmail', '2025-06-05', '234'),
(20, 'hasna', 'riyas', 'GOOVINTHA0@GMAIL.COM', '2025-06-12', '123');

-- --------------------------------------------------------

--
-- Table structure for table `stu_dent`
--

CREATE TABLE `stu_dent` (
  `id` int(11) NOT NULL,
  `St_name` varchar(15) NOT NULL,
  `Add_no` varchar(24) NOT NULL,
  `Dob` date NOT NULL,
  `Address` varchar(25) NOT NULL,
  `Nic` int(12) NOT NULL,
  `Dep` varchar(20) NOT NULL,
  `Religion` varchar(10) NOT NULL,
  `Phone_no` int(10) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Submit_doc` text DEFAULT NULL,
  `Gender` varchar(7) NOT NULL,
  `pasword` int(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stu_dent`
--

INSERT INTO `stu_dent` (`id`, `St_name`, `Add_no`, `Dob`, `Address`, `Nic`, `Dep`, `Religion`, `Phone_no`, `Email`, `Submit_doc`, `Gender`, `pasword`) VALUES
(10, '', '', '0000-00-00', '', 0, '', '', 0, '', '', '', 0),
(4, 'vithu', '121211', '2025-06-18', 'vavuniya, vaarikkuttyoor', 12212, '2nd Year English', 'Buddhis', 775835116, 'wwwvithurshanan0001@gmail.com', 'dcxdx', 'Male', 0),
(5, 'ssss', '222', '2025-06-14', 'vavuniya', 3333, '2nd Year IT', 'Christian', 775835116, 'wwwvithurshanan0001@gmail.com', 'wde', 'Other', 0),
(1, 'vithu', '2221', '2025-06-03', 'vavuniya, vaarikkuttyoor', 388933, '1st Year IT', 'Hindu', 775835116, 'wwwvithurshanan0001@gmail.com', 'edwe', 'Male', 123),
(12, 'kavya', '2525', '2003-06-27', 'mannar', 2147483647, '1st year IT', 'Hindu', 70222222, 'kavya@gmail.com', 'Abc', 'Female', 0),
(9, 'VITHU', '3434', '2025-07-03', 'vavuniya, vaarikkuttyoor', 2345, '1st Year English', 'Islam', 775835116, 'wwwvithurshanan0001@gmail.com', 'ssas', 'Male', 0),
(3, 'maaadd', '454', '2025-06-03', 'vavuniya, vaarikkuttyoor', 388933, '2nd Year IT', 'Hindu', 33444545, 'wwwvithurshanan0001@gmail.com', 'grgfgfgf', 'Male', 33333),
(14, 'maya', '5656', '2001-03-09', 'Mannar', 20013456, '2nd year English', 'Hindu', 72456787, 'abc@gmail.com', 'bbb', 'female', 0),
(13, 'Aflal', '6161', '2000-05-04', 'Madu', 2000345687, '2nd year IT', 'Islam', 762343555, 'aflal@gmil.com', 'ERYU', 'Male', 0),
(7, 'merina', 'man/it/2022/f/', '2019-01-07', 'ati mannar', 2147483647, '2nd Year IT', 'Christian', 123456789, 'merina@gmail.com', 'a/l ', 'Male', 0),
(6, 'VITHU', 'MAN/IT/F/42', '2025-06-03', 'vavuniya, vaarikkuttyoor', 3787322, '2nd Year IT', 'Hindu', 775835116, 'wwwvithurshanan0001@gmail.com', 'A/L O/L', 'Male', 0);

-- --------------------------------------------------------

--
-- Table structure for table `st_aff`
--

CREATE TABLE `st_aff` (
  `Sf_name` varchar(20) NOT NULL,
  `Sf_no` varchar(10) NOT NULL,
  `Dob` date NOT NULL,
  `Address` varchar(30) NOT NULL,
  `Nic` varchar(12) NOT NULL,
  `Gender` varchar(8) NOT NULL,
  `Sf_type` varchar(19) NOT NULL,
  `Salary` int(10) NOT NULL,
  `Phone` int(10) NOT NULL,
  `Email` varchar(40) DEFAULT NULL,
  `Religion` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `st_aff`
--

INSERT INTO `st_aff` (`Sf_name`, `Sf_no`, `Dob`, `Address`, `Nic`, `Gender`, `Sf_type`, `Salary`, `Phone`, `Email`, `Religion`) VALUES
('nilojana', '55454', '2025-06-10', 'vavuniya, vaarikkuttyoor', '444456', 'Female', 'Visiting Lectures', 60000, 775835116, 'wwwvithurshanan0001@gmail.com', 'Christian');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `log_in`
--
ALTER TABLE `log_in`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stu_dent`
--
ALTER TABLE `stu_dent`
  ADD PRIMARY KEY (`Add_no`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `st_aff`
--
ALTER TABLE `st_aff`
  ADD PRIMARY KEY (`Sf_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `log_in`
--
ALTER TABLE `log_in`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `stu_dent`
--
ALTER TABLE `stu_dent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
