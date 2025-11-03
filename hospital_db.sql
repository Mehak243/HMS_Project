-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 07:50 PM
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
-- Database: `hospital_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `doctorfee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `hospitalfee` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `specialization`, `doctorfee`, `hospitalfee`) VALUES
(1, 'Dr. Ahsan Khan', 'Cardiologist', 3000.00, 500.00),
(2, 'Dr. Saira Rehan', 'Dermatologist', 2500.00, 400.00),
(3, 'Dr. Bilal Ahmed', 'Neurologist', 3500.00, 700.00),
(4, 'Dr. Hina Rehman', 'Dentist', 2000.00, 300.00),
(5, 'Dr. Usman Tariq', 'Orthopedic Surgeon', 3200.00, 600.00),
(6, 'Dr. Nida Qureshi', 'Pediatrician', 2800.00, 500.00),
(7, 'Dr. Ali Hamza', 'ENT Specialist', 2600.00, 400.00),
(8, 'Dr. Farah Saeed', 'Gynecologist', 3400.00, 700.00),
(9, 'Dr. Imran Rauf', 'General Surgeon', 3100.00, 600.00),
(10, 'Dr. Rabia Shafiq', 'Psychiatrist', 3600.00, 800.00);

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `reason` text NOT NULL,
  `fee` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `age`, `contact`, `doctor_id`, `appointment_date`, `reason`, `fee`) VALUES
(1, 'Ali Raza', 33, '301234567', 1, '2025-10-29', 'Chest pain and checkup', 3500.00),
(2, 'Sara', 25, '331876543', 2, '2025-10-30', 'Skin allergy', 2900.00),
(3, 'Usman', 40, '32112233', 3, '2025-11-02', 'Migraine follow-up', 4200.00),
(4, 'Hassan ', 28, '341223344', 5, '2025-11-03', 'Knee pain', 3800.00),
(5, 'Laiba', 22, '4347266482', 6, '2025-11-05', 'Child vaccination', 3300.00),
(8, 'Uzair', 29, '8302472740', 3, '2025-10-30', 'Checkup', 4200.00),
(9, 'Taha', 16, '3847284722', 5, '2025-10-31', 'Leg Pain', 3800.00),
(10, 'Aliyan', 32, '6453542386', 1, '2025-10-10', 'Chest pain and breathlessness', 3500.00),
(11, 'Samaira', 25, '6574839201', 2, '2025-10-11', 'Skin allergy and itching', 2900.00),
(12, 'Bilal', 40, '6483927105', 3, '2025-10-12', 'Severe headache and dizziness', 4200.00),
(13, 'Hina', 29, '6591038476', 4, '2025-10-13', 'Toothache and cavity pain', 2300.00),
(14, 'Umair', 45, '6427389104', 5, '2025-10-14', 'Back pain after injury', 3800.00),
(15, 'Ayesha', 36, '6473829102', 6, '2025-10-15', 'Child vaccination follow-up', 3300.00),
(16, 'Talha', 18, '6547281930', 7, '2025-10-16', 'Sore throat and ear infection', 3000.00),
(17, 'Maryam', 27, '6402938175', 8, '2025-10-17', 'Prenatal consultation', 4100.00),
(18, 'Zain', 55, '6491730258', 9, '2025-10-18', 'Post-surgery checkup', 3700.00),
(19, 'Hussain', 22, '6528493017', 10, '2025-10-19', 'Anxiety and sleep disorder', 4400.00),
(20, 'Khadija', 31, '6482019753', 2, '2025-10-20', 'Acne treatment follow-up', 2900.00),
(21, 'Imran', 47, '6409837215', 1, '2025-10-21', 'Routine heart checkup', 3500.00),
(22, 'Fatima', 20, '6471203985', 6, '2025-10-22', 'Pediatric consultation', 3300.00),
(23, 'Nouman', 60, '6530298471', 9, '2025-10-23', 'General surgery follow-up', 3700.00),
(24, 'Maham', 26, '6467389204', 4, '2025-10-24', 'Tooth cleaning and scaling', 2300.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
