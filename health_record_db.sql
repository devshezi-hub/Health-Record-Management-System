-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 22, 2026 at 09:33 PM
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
-- Database: `health_record_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appt_date` date NOT NULL,
  `appt_time` time NOT NULL,
  `status` enum('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `doctor_id`, `appt_date`, `appt_time`, `status`) VALUES
(1, 1, 1, '1987-02-07', '16:06:00', 'Completed'),
(2, 2, 1, '2026-07-19', '11:00:00', 'Completed'),
(4, 4, 1, '2026-07-25', '22:00:00', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `user_id`, `full_name`, `specialization`, `contact`, `email`) VALUES
(1, 2, 'Dr. Ahmed Khan', 'General Physician', '03001234567', ''),
(2, 11, 'Dr. Aqsa Chandio', 'Psychiatrist', '03153024718', 'aqsachandiobaloch@gmail.com'),
(3, 13, 'Dr. Sara Khan', 'Cardiologist', '	03331234567', 'drsara@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `lab_tests`
--

CREATE TABLE `lab_tests` (
  `test_id` int(11) NOT NULL,
  `record_id` int(11) NOT NULL,
  `test_name` varchar(100) NOT NULL,
  `result` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Completed') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `record_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `diagnosis` text NOT NULL,
  `symptoms` text DEFAULT NULL,
  `blood_pressure` varchar(20) DEFAULT NULL,
  `temperature` varchar(20) DEFAULT NULL,
  `weight` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `visit_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_records`
--

INSERT INTO `medical_records` (`record_id`, `patient_id`, `doctor_id`, `appointment_id`, `diagnosis`, `symptoms`, `blood_pressure`, `temperature`, `weight`, `notes`, `visit_date`) VALUES
(1, 2, 1, NULL, 'Viral Fever', 'Fever and headache', NULL, NULL, NULL, 'Advised rest and hydration', '2026-07-18'),
(2, 3, 1, NULL, 'Viral Fever.\r\nTyphoid.', 'Fever, body ache, weakness.\r\nHigh fever, stomach pain, loss of appetite.', NULL, NULL, NULL, 'Rest advised, drink plenty of fluids.\r\nBlood test recommended, avoid oily food.\r\n', '2026-07-19'),
(3, 2, 1, NULL, 'Migraine', 'Severe headache, nausea, sensitivity to light', NULL, NULL, NULL, 'Avoid bright light, rest in dark room', '2026-07-19'),
(4, 4, 1, NULL, 'Acute Bronchitis.', 'Persistent cough, mild fever, sore throat, chest discomfort, fatigue, occasional shortness of breath.', NULL, NULL, NULL, 'Patient advised to drink plenty of fluids, get adequate rest, avoid smoking and dusty environments, complete the prescribed medication course, and return for follow-up after 5–7 days if symptoms do not improve or worsen.', '2026-07-20'),
(5, 7, 1, NULL, 'Viral Upper Respiratory Tract Infection (Viral Flu).', 'Fever,\r\nSore throat,\r\nDry cough,\r\nBody aches.', NULL, NULL, NULL, 'Patient was advised to take all prescribed medications on time, maintain adequate hydration, and get sufficient rest. Avoid cold drinks and strenuous physical activity until full recovery. Return for follow-up after 5 days or immediately if fever persists, breathing difficulty develops, or symptoms worsen.', '2026-07-22'),
(6, 5, 1, NULL, 'Acute Bronchitis', 'Persistent cough\r\nMild fever\r\nChest congestion\r\nFatigue', NULL, NULL, NULL, 'Patient was advised to avoid smoking and exposure to dust or cold weather. Increase fluid intake, take adequate rest, and return for follow-up after 7 days. Seek immediate medical attention if breathing difficulty or high fever develops.', '2026-07-22'),
(7, 8, 1, NULL, 'Acute Viral Upper Respiratory Tract Infection (Viral Flu)', 'High fever (101°F)\r\nPersistent dry cough\r\nSore throat\r\nBody aches\r\nMild headache\r\nFatigue for the last 3 days', NULL, NULL, NULL, 'Patient appears clinically stable. No signs of pneumonia or severe respiratory distress at the time of examination. Follow-up is advised after 5 days or earlier if symptoms worsen.', '2026-07-23');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dob` date DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `user_id`, `full_name`, `gender`, `dob`, `contact`, `address`) VALUES
(1, 3, 'Ayesha Bibi', 'Female', '1998-04-12', '03111234567', 'Hyderabad, Sindh'),
(2, 5, 'Ali Raza', 'Male', '1995-05-25', '03211234567', 'Latifabad, Hyderabad'),
(3, 7, 'Absar', 'Female', '2009-02-27', '03463850151', 'Pakistan/Hyderabad'),
(4, 8, 'Shahzaib Chandio', 'Male', '2014-05-18', '03103773064', 'Pakistan /Hyderabad'),
(5, 9, 'Sana ', 'Female', '1999-09-19', '03101234567', 'Islamabad / Punjab'),
(6, 10, 'Ismail ', 'Male', '2025-04-19', '03102345678', 'Balochistan / Quetta'),
(7, 14, 'Umaima Shahzadi', 'Female', '2015-08-09', '03103773064', 'Pakistan / Karachi'),
(8, 15, 'Taha Magsi', 'Male', '2001-02-14', '03102333333', 'Pakistan / sindh');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `prescription_id` int(11) NOT NULL,
  `record_id` int(11) NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `dosage` varchar(50) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `instructions` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`prescription_id`, `record_id`, `medicine_name`, `dosage`, `duration`, `instructions`) VALUES
(1, 1, 'panadol', '500mg twice a day', '', 'Take after meals'),
(2, 2, 'Amoxicillin.', '500mg three times a day', '', 'Complete full course, take after meals'),
(3, 3, 'Disprin', '1 tablet as needed', '', 'Dissolve in water before taking'),
(4, 4, 'Amoxicillin 500 mg', '1 Capsule, 3 times daily (after meals)', '7 Days', 'Drink plenty of warm fluids and water.\r\nGet adequate rest.\r\nAvoid smoking, dust, and cold air.\r\nComplete the full course of prescribed medicines.\r\nGargle with warm salt water if the throat is sore.\r\nSeek medical attention immediately if breathing becomes '),
(5, 4, 'Paracetamol 500 mg', '1 Tablet every 6–8 hours (if fever or pain)', '5 Days', 'Drink plenty of warm fluids and water.\r\nGet adequate rest.\r\nAvoid smoking, dust, and cold air.\r\nComplete the full course of prescribed medicines.\r\nGargle with warm salt water if the throat is sore.\r\nSeek medical attention immediately if breathing becomes '),
(6, 4, 'Ambroxol Syrup', '10 mL, 3 times daily', '7 Days', 'Drink plenty of warm fluids and water.\r\nGet adequate rest.\r\nAvoid smoking, dust, and cold air.\r\nComplete the full course of prescribed medicines.\r\nGargle with warm salt water if the throat is sore.\r\nSeek medical attention immediately if breathing becomes '),
(7, 4, 'Cetirizine 10 mg', '1 Tablet at night', '5 Days', 'Drink plenty of warm fluids and water.\r\nGet adequate rest.\r\nAvoid smoking, dust, and cold air.\r\nComplete the full course of prescribed medicines.\r\nGargle with warm salt water if the throat is sore.\r\nSeek medical attention immediately if breathing becomes '),
(8, 2, 'Amoxicillin 500 mg', '1 Capsule, 3 times daily (after meals)', '7 Days', 'Drink plenty of warm fluids and water.'),
(9, 5, 'Paracetamol 500 mg', '1 tablet', '7', 'Take all medicines exactly as prescribed by the doctor. Complete the full course of medication even if symptoms improve. Drink plenty of water, eat light and nutritious meals, and get adequate rest. Avoid self-medication and consult your doctor immediatel'),
(10, 5, 'Cetirizine 10 mg', '1 tablet', '5', 'Take all medicines exactly as prescribed by the doctor. Complete the full course of medication even if symptoms improve. Drink plenty of water, eat light and nutritious meals, and get adequate rest. Avoid self-medication and consult your doctor immediatel'),
(11, 5, 'Vitamin C 500 mg', '1 tablet', '2', 'Take all medicines exactly as prescribed by the doctor. Complete the full course of medication even if symptoms improve. Drink plenty of water, eat light and nutritious meals, and get adequate rest. Avoid self-medication and consult your doctor immediatel'),
(12, 6, 'Amoxicillin 500 mg', '1 Capsule', '7', 'Take three times daily after meals for 7 days.'),
(13, 7, 'Paracetamol 500 mg', '1 tablet three times daily after meals', '5 Days', 'Take all medicines exactly as prescribed.\r\nDrink plenty of water and warm fluids.\r\nGet adequate rest for at least 3–5 days.\r\nAvoid cold drinks and dusty environments.\r\nGargle with warm salt water twice daily for sore throat.\r\nReturn immediately if fever p'),
(14, 7, 'Cetirizine 10 mg', '1 tablet at bedtime', '5 Days', 'Take all medicines exactly as prescribed.\r\nDrink plenty of water and warm fluids.\r\nGet adequate rest for at least 3–5 days.\r\nAvoid cold drinks and dusty environments.\r\nGargle with warm salt water twice daily for sore throat.\r\nReturn immediately if fever p'),
(15, 7, 'Vitamin C 500 mg', '1 tablet once daily after breakfast', '7 Days', 'Take all medicines exactly as prescribed.\r\nDrink plenty of water and warm fluids.\r\nGet adequate rest for at least 3–5 days.\r\nAvoid cold drinks and dusty environments.\r\nGargle with warm salt water twice daily for sore throat.\r\nReturn immediately if fever p');

-- --------------------------------------------------------

--
-- Table structure for table `prescription_instructions`
--

CREATE TABLE `prescription_instructions` (
  `instruction_id` int(11) NOT NULL,
  `record_id` int(11) NOT NULL,
  `general_instructions` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','receptionist','patient') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `full_name` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`, `created_at`, `full_name`, `contact`, `address`) VALUES
(1, 'shezi', 'shezi@gmail.com', '$2y$10$yEeD45T9dI43dQVYMoy9BeWevyMuxC.wuv9GQeP03PQf7VaECdUvK', 'admin', '2026-06-21 19:02:00', NULL, NULL, NULL),
(2, 'drahmed', 'drahmed@gmail.com', '$2y$10$WFcRbqgGoOHR7JoJPXOa/u7dCUH0nRa6Lwrjp0haXmqhVFFCoClRu', 'doctor', '2026-06-21 19:02:00', NULL, NULL, NULL),
(3, 'ayesha', 'ayesha@gmail.com', '$2y$10$TX9k33fBjLtjcDwyWFVDI.G3CNczl0a0jc64QdvZFFwxZiwRJwzvi', 'patient', '2026-06-21 19:02:00', NULL, NULL, NULL),
(4, 'reception1', 'reception1@gmail.com', '$2y$10$0y/I8FpoQ1PJywsEA8WzFO1Fc.fS2fuDD0fp5DiJ7Wr9bR00IT3Z2', 'receptionist', '2026-06-21 19:02:00', NULL, NULL, NULL),
(5, 'aliraza', 'aliraza@gmail.com', '$2y$10$9BHnvo9ji6Ovx6UQAMwRwOW0L0NclNPFguiHUmtBWDPen501Bwcmi', 'patient', '2026-07-18 20:18:43', NULL, NULL, NULL),
(7, 'absar1', 'absar@gmail.com', '$2y$10$KOexqafPJFUtdXf8px1E0e74QWK8LswI7l1HO32AsqUAZkBMPgzJS', 'patient', '2026-07-19 19:04:50', NULL, NULL, NULL),
(8, 'shahzaib', 'shahzaib@agmail.com', '$2y$10$q8guP8ovCTt76spACrRg4uge10rfZglw9X1H0uruzPJTJ/l./TO2O', 'patient', '2026-07-20 18:31:18', NULL, NULL, NULL),
(9, 'sana1100', 'sana1100@gmail.com', '$2y$10$znLoTRvwaIuQqi.rvHp07.E2CKuc.D7pVYoViC6O3KZ1Bn7.o6x0G', 'patient', '2026-07-20 19:04:32', NULL, NULL, NULL),
(10, 'ismailali', 'ismailali@gmail.com', '$2y$10$GXlpn7KQh9VqBZ53nbWPuOqSJzwM8JmEwoFEhqE5pF5DzebS/Vaum', 'patient', '2026-07-20 20:01:50', NULL, NULL, NULL),
(11, 'aqsachandio1', 'aqsachandiobaloch@gmail.com', '$2y$10$m.q2p7Le6nK96FYNvIFGIOF1ThUSEhJ8xFT89DTuCgfew9bmsxYsG', 'doctor', '2026-07-20 21:15:47', NULL, NULL, NULL),
(12, '	saraahmed', 'saraahmed@gmail.com', '$2y$10$dsneHYM8kXQnwtnhCs3A1.ZYPsgdgrt8QijnKip6qJWqADICofsuS', 'receptionist', '2026-07-21 19:47:55', 'Sara Ahmed', '03451254567', 'Qasimabad, Hyderabad'),
(13, 'drsara', 'drsara@gmail.com', '$2y$10$YtQvz6p1EQQvJgoKlIpABOXpceBZms7.vUNr2Z12IC0Vw/alsBdHy', 'doctor', '2026-07-21 19:49:33', NULL, NULL, NULL),
(14, 'umaimashahzadi', 'umaimashahzadi1@gmail.com', '$2y$10$fGM8UlCE4FVkdU.dFUVO9u76Nh2e8lJnwJTrxVHcYDQjpyfnLSUuq', 'patient', '2026-07-22 12:56:15', NULL, NULL, NULL),
(15, 'tahamagsi', 'tahamagsi@gmail.com', '$2y$10$ZHPyT/LhA4km1odFBUNMluTMrrAhBbRHpT4KQ.GupvdmomkstvWge', 'patient', '2026-07-22 18:57:32', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `lab_tests`
--
ALTER TABLE `lab_tests`
  ADD PRIMARY KEY (`test_id`),
  ADD KEY `record_id` (`record_id`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`prescription_id`),
  ADD KEY `record_id` (`record_id`);

--
-- Indexes for table `prescription_instructions`
--
ALTER TABLE `prescription_instructions`
  ADD PRIMARY KEY (`instruction_id`),
  ADD KEY `fk_prescription_instruction_record` (`record_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lab_tests`
--
ALTER TABLE `lab_tests`
  MODIFY `test_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `prescription_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `prescription_instructions`
--
ALTER TABLE `prescription_instructions`
  MODIFY `instruction_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `lab_tests`
--
ALTER TABLE `lab_tests`
  ADD CONSTRAINT `lab_tests_ibfk_1` FOREIGN KEY (`record_id`) REFERENCES `medical_records` (`record_id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_ibfk_3` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`) ON DELETE SET NULL;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`record_id`) REFERENCES `medical_records` (`record_id`) ON DELETE CASCADE;

--
-- Constraints for table `prescription_instructions`
--
ALTER TABLE `prescription_instructions`
  ADD CONSTRAINT `fk_prescription_instruction_record` FOREIGN KEY (`record_id`) REFERENCES `medical_records` (`record_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
