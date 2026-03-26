-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 22, 2025 at 03:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `movie_ticket_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrator`
--

CREATE TABLE `administrator` (
  `AdminID` int(11) NOT NULL,
  `Fname` varchar(100) DEFAULT NULL,
  `Mname` varchar(50) DEFAULT NULL,
  `Lname` varchar(100) DEFAULT NULL,
  `Sex` varchar(10) DEFAULT NULL,
  `Age` int(11) DEFAULT NULL,
  `MobilePhone` varchar(15) DEFAULT NULL,
  `OfficePhone` varchar(15) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ProfilePhoto` longblob DEFAULT NULL,
  `Email` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrator`
--

INSERT INTO `administrator` (`AdminID`, `Fname`, `Mname`, `Lname`, `Sex`, `Age`, `MobilePhone`, `OfficePhone`, `username`, `password`, `ProfilePhoto`, `Email`) VALUES
(1, 'Tesema', 'Melka', 'Shiferaw', 'male', 22, '0935433756', '01135433456', 'Tese', '6250', 0xffd8ffe000104a46494600010102012c012c0000ffe20c584943435f50524f46494c4500010100000c484c696e6f021000006d6e74725247422058595a2007ce00020009000600310000616373704d5346540000000049454320735247420000000000000000000000000000f6d6000100000000d32d4850202000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000001163707274000001500000003364657363000001840000006c77747074000001f000000014626b707400000204000000147258595a00000218000000146758595a0000022c000000146258595a0000024000000014646d6e640000025400000070646d6464000002c400000088767565640000034c0000008676696577000003d4000000246c756d69000003f8000000146d6561730000040c0000002474656368000004300000000c725452430000043c0000080c675452430000043c0000080c625452430000043c0000080c7465787400000000436f70797269676874202863292031393938204865776c6574742d5061636b61726420436f6d70616e790000646573630000000000000012735247422049454336313936362d322e31000000000000000000000012735247422049454336313936362d322e310000000'melkatesema@gmaail.com');

-- --------------------------------------------------------

--
-- Table structure for table `available_seat`
--

CREATE TABLE `available_seat` (
  `SeatID` int(11) NOT NULL,
  `SeatNo` varchar(10) DEFAULT NULL,
  `SeatLevel` varchar(20) DEFAULT NULL,
  `ScheduleID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `BookingID` int(11) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `ScheduleID` int(11) NOT NULL,
  `SeatNo` varchar(10) NOT NULL,
  `BookingDate` datetime NOT NULL DEFAULT current_timestamp(),
  `PaymentStatus` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `CustomerID` int(11) NOT NULL,
  `Fname` varchar(100) DEFAULT NULL,
  `Lname` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Sex` varchar(10) DEFAULT NULL,
  `Age` int(11) DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_number` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`CustomerID`, `Fname`, `Lname`, `Email`, `Sex`, `Age`, `username`, `password`, `phone_number`) VALUES
(1, 'Alice', 'Johnson', 'alice.johnson@example.com', 'Female', 28, '', '', ''),
(2, 'Bob', 'Williams', 'bob.williams@example.com', 'Male', 33, '', '', ''),
(3, 'Tese', 'mele', 't@m.com', 'm', 12, '', '', ''),
(4, 'xdgfh', 'jkghk', 'fchgjh@dgsf', '5', 57, '', '', ''),
(5, 'temesgen', 'degefa', 'ahmedadem290@gmail.com', 'male', 6, '', '', ''),
(6, 'temesgen', 'degefa', 'degefatemesgen065@gmail.com', 'male', 23, '', '', ''),
(7, 'jhy', 'fgjfg', 'selmfaye30@gmail.com', 'male', 34, '', '', ''),
(8, 'belete', 'sisay', '21bsisay@gmail.com', 'male', 13, '21bsisay@gmail.com', '$2y$10$Jc/nS282QETdg7RQrZ02yO36pwTub2A4TFgbQyQ81kfMtcH1ATDxq', '0902734648'),
(9, 'belete', 'sisay', '21bsiy@gmail.com', 'male', 10, 'tome', '$2y$10$kSJtswB1KW8lwVLjzf31ieZM9duGh7hXauSWrYCHN00J.I7pHacUO', '0902734648'),
(10, 'belete', 'sisay', '21by@gmail.com', 'male', 10, '1', '$2y$10$N35eKwnz89lCjHytuNOlgOLEO03A3.uFB506tr0j.Az6j3JjxQxxm', '0902734648'),
(11, 'Tesema', 'Melka', 'melkatesema@gmail.com', 'male', 22, 'tese', '$2y$10$MZ9l8g/Kw2gFrTwueMA7DeaR8fBvL32t1eW6oo0jWtxjFRAQEVha.', '0935433756');

-- --------------------------------------------------------

--
-- Table structure for table `movie`
--

CREATE TABLE `movie` (
  `MovieID` int(11) NOT NULL,
  `MovieTitle` varchar(255) DEFAULT NULL,
  `Genre` varchar(100) DEFAULT NULL,
  `Director` varchar(100) DEFAULT NULL,
  `Cast` text DEFAULT NULL,
  `CreatedDate` date DEFAULT NULL,
  `ProfileImage` varchar(255) DEFAULT NULL,
  `ScheduleID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movie`
--

INSERT INTO `movie` (`MovieID`, `MovieTitle`, `Genre`, `Director`, `Cast`, `CreatedDate`, `ProfileImage`, `ScheduleID`) VALUES
(2, 'The Godfather', 'Crime', 'Francis Ford Coppola', 'Marlon Brando, Al Pacino', '1972-03-24', 'download.jpg', NULL),
(6, 'አዲሱ ሰው', 'ሙሉ ፊልም', 'አለማየሁ', 'ተሰማ', '2024-12-13', 'አዲሱ ሰው.jpg', NULL),
(7, 'ኪያ', 'ሙሉ ፊልም', 'አለምሰገድ', 'ተመስገን', '2024-12-22', 'ኪያ.jpg', NULL),
(8, 'ድርድር', 'ሙሉ ፊልም', 'ወንዶሰን', 'በለተ', '2024-12-29', 'ድርድር.jpg', NULL),
(10, 'እንደ ሀገር', 'ሙሉ ፊልም', 'አለመየሁ', 'ተመስገን', '2024-12-28', 'እንደ ሀገር.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `movie_schedule`
--

CREATE TABLE `movie_schedule` (
  `ScheduleID` int(11) NOT NULL,
  `MovieID` int(11) DEFAULT NULL,
  `Scheduled` time DEFAULT NULL,
  `GenerateDay` date DEFAULT NULL,
  `GeneratedBy` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movie_schedule`
--

INSERT INTO `movie_schedule` (`ScheduleID`, `MovieID`, `Scheduled`, `GenerateDay`, `GeneratedBy`) VALUES
(6, 2, '00:20:24', '0000-00-00', 6),
(7, 2, '00:20:24', '0000-00-00', 6);

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `ReportID` int(11) NOT NULL,
  `ReportDate` datetime DEFAULT NULL,
  `ReportDetail` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` int(11) NOT NULL,
  `Fname` varchar(100) DEFAULT NULL,
  `Lname` varchar(100) DEFAULT NULL,
  `Sex` varchar(10) DEFAULT NULL,
  `Age` int(11) DEFAULT NULL,
  `Salary` decimal(10,2) DEFAULT NULL,
  `MobilePhone` varchar(15) DEFAULT NULL,
  `OfficePhone` varchar(15) DEFAULT NULL,
  `ProfileImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `Fname`, `Lname`, `Sex`, `Age`, `Salary`, `MobilePhone`, `OfficePhone`, `ProfileImage`) VALUES
(6, 'Tesema', 'melka', 'male', 13, 10000.00, '05464895', '054645', NULL),
(7, 'bel', 'wetger', 'female', 45, 5454.00, '456546', '47567658', NULL),
(8, 'bel', 'wetger', 'female', 45, 5454.00, '456546', '47567658', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ticket`
--

CREATE TABLE `ticket` (
  `TicketID` int(11) NOT NULL,
  `TicketName` varchar(255) DEFAULT NULL,
  `TicketDate` datetime DEFAULT NULL,
  `CustomerID` int(11) DEFAULT NULL,
  `ScheduleID` int(11) DEFAULT NULL,
  `SeatNo` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `tx_ref` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'ETB',
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `tx_ref`, `full_name`, `email`, `amount`, `currency`, `status`, `created_at`) VALUES
(1, 'TX-1740164783', 'belete', '21bsisay@gmail.com', 60.00, 'ETB', 'pending', '2025-02-21 19:06:23'),
(2, 'TX-1740165053', 'belete', '21bsisay@gmail.com', 60.00, 'ETB', 'pending', '2025-02-21 19:10:53'),
(3, 'TX-1740165375', 'belete', '21bsisay@gmail.com', 60.00, 'ETB', 'pending', '2025-02-21 19:16:15'),
(4, 'TX-1740165464', 'belete', '21bsisay@gmail.com', 100.00, 'ETB', 'pending', '2025-02-21 19:17:44'),
(5, 'TX-1740165465', 'belete', '21bsisay@gmail.com', 100.00, 'ETB', 'pending', '2025-02-21 19:17:45'),
(6, 'TX-1740166071', 'belete', '21bsisay@gmail.com', 98.00, 'ETB', 'pending', '2025-02-21 19:27:51'),
(7, 'TX-1740187212', 'Tesema', 'melkatesema@gmail.com', 96.00, 'ETB', 'pending', '2025-02-22 01:20:12'),
(8, 'TX-1740192747', 'Tesema', 'melkatesema@gmail.com', 96.00, 'ETB', 'pending', '2025-02-22 02:52:27'),
(9, 'TX-1740193154', 'Tesema Melka', 'melkatesema@gmail.com', 98.00, 'ETB', 'pending', '2025-02-22 02:59:14'),
(10, 'TX-1740202997', 'Tesema Melka', 'melkatesema@gmail.com', 60.00, 'ETB', 'pending', '2025-02-22 05:43:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrator`
--
ALTER TABLE `administrator`
  ADD PRIMARY KEY (`AdminID`);

--
-- Indexes for table `available_seat`
--
ALTER TABLE `available_seat`
  ADD PRIMARY KEY (`SeatID`),
  ADD KEY `ScheduleID` (`ScheduleID`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`BookingID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ScheduleID` (`ScheduleID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`CustomerID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `movie`
--
ALTER TABLE `movie`
  ADD PRIMARY KEY (`MovieID`),
  ADD KEY `fk_schedule` (`ScheduleID`);

--
-- Indexes for table `movie_schedule`
--
ALTER TABLE `movie_schedule`
  ADD PRIMARY KEY (`ScheduleID`),
  ADD KEY `MovieID` (`MovieID`),
  ADD KEY `fk_generated_by` (`GeneratedBy`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`ReportID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`);

--
-- Indexes for table `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`TicketID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ScheduleID` (`ScheduleID`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tx_ref` (`tx_ref`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `available_seat`
--
ALTER TABLE `available_seat`
  MODIFY `SeatID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `BookingID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `CustomerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `movie`
--
ALTER TABLE `movie`
  MODIFY `MovieID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `movie_schedule`
--
ALTER TABLE `movie_schedule`
  MODIFY `ScheduleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `ReportID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `StaffID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ticket`
--
ALTER TABLE `ticket`
  MODIFY `TicketID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `available_seat`
--
ALTER TABLE `available_seat`
  ADD CONSTRAINT `available_seat_ibfk_1` FOREIGN KEY (`ScheduleID`) REFERENCES `movie_schedule` (`ScheduleID`);

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`ScheduleID`) REFERENCES `movie_schedule` (`ScheduleID`);

--
-- Constraints for table `movie`
--
ALTER TABLE `movie`
  ADD CONSTRAINT `fk_schedule` FOREIGN KEY (`ScheduleID`) REFERENCES `movie_schedule` (`ScheduleID`);

--
-- Constraints for table `movie_schedule`
--
ALTER TABLE `movie_schedule`
  ADD CONSTRAINT `fk_generated_by` FOREIGN KEY (`GeneratedBy`) REFERENCES `staff` (`StaffID`) ON DELETE CASCADE,
  ADD CONSTRAINT `movie_schedule_ibfk_1` FOREIGN KEY (`MovieID`) REFERENCES `movie` (`MovieID`);

--
-- Constraints for table `ticket`
--
ALTER TABLE `ticket`
  ADD CONSTRAINT `ticket_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`),
  ADD CONSTRAINT `ticket_ibfk_2` FOREIGN KEY (`ScheduleID`) REFERENCES `movie_schedule` (`ScheduleID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
