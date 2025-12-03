-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 21, 2025 at 07:58 AM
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
-- Database: `healthmate_llm_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `Clinical_Data`
--

CREATE TABLE `Clinical_Data` (
  `clinical_data_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `symptoms` text DEFAULT NULL,
  `vitals` text DEFAULT NULL,
  `history` text DEFAULT NULL,
  `query_task` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Clinical_Data_Diagnoses`
--

CREATE TABLE `Clinical_Data_Diagnoses` (
  `clinical_data_id` int(11) NOT NULL,
  `diagnosis_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Diagnoses`
--

CREATE TABLE `Diagnoses` (
  `diagnosis_id` int(11) NOT NULL,
  `icd_code` varchar(20) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Feedback`
--

CREATE TABLE `Feedback` (
  `feedback_id` int(11) NOT NULL,
  `report_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Image_Uploads`
--

CREATE TABLE `Image_Uploads` (
  `image_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `upload_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `LLM_Reports`
--

CREATE TABLE `LLM_Reports` (
  `report_id` int(11) NOT NULL,
  `clinical_data_id` int(11) NOT NULL,
  `generated_output` text NOT NULL,
  `model_used` varchar(100) DEFAULT NULL,
  `generation_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(500) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Patients`
--

CREATE TABLE `Patients` (
  `patient_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `medical_record_number` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Prompt_History`
--

CREATE TABLE `Prompt_History` (
  `prompt_id` int(11) NOT NULL,
  `clinical_data_id` int(11) NOT NULL,
  `final_prompt` text NOT NULL,
  `prompt_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Users`
--

CREATE TABLE `Users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('Clinician','Admin') NOT NULL DEFAULT 'Clinician',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Clinical_Data`
--
ALTER TABLE `Clinical_Data`
  ADD PRIMARY KEY (`clinical_data_id`),
  ADD KEY `fk_clinical_data_user_idx` (`user_id`),
  ADD KEY `fk_clinical_data_patient_idx` (`patient_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `Clinical_Data_Diagnoses`
--
ALTER TABLE `Clinical_Data_Diagnoses`
  ADD PRIMARY KEY (`clinical_data_id`,`diagnosis_id`),
  ADD KEY `fk_cdd_diagnoses` (`diagnosis_id`);

--
-- Indexes for table `Diagnoses`
--
ALTER TABLE `Diagnoses`
  ADD PRIMARY KEY (`diagnosis_id`),
  ADD UNIQUE KEY `icd_code_UNIQUE` (`icd_code`);

--
-- Indexes for table `Feedback`
--
ALTER TABLE `Feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_feedback_report_idx` (`report_id`),
  ADD KEY `fk_feedback_user_idx` (`user_id`);

--
-- Indexes for table `Image_Uploads`
--
ALTER TABLE `Image_Uploads`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `fk_image_uploads_patient_idx` (`patient_id`);

--
-- Indexes for table `LLM_Reports`
--
ALTER TABLE `LLM_Reports`
  ADD PRIMARY KEY (`report_id`),
  ADD UNIQUE KEY `clinical_data_id_UNIQUE` (`clinical_data_id`),
  ADD KEY `idx_generation_timestamp` (`generation_timestamp`);

--
-- Indexes for table `Patients`
--
ALTER TABLE `Patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD UNIQUE KEY `medical_record_number_UNIQUE` (`medical_record_number`);

--
-- Indexes for table `Prompt_History`
--
ALTER TABLE `Prompt_History`
  ADD PRIMARY KEY (`prompt_id`),
  ADD UNIQUE KEY `clinical_data_id_UNIQUE` (`clinical_data_id`);

--
-- Indexes for table `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username_UNIQUE` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Clinical_Data`
--
ALTER TABLE `Clinical_Data`
  MODIFY `clinical_data_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Diagnoses`
--
ALTER TABLE `Diagnoses`
  MODIFY `diagnosis_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Feedback`
--
ALTER TABLE `Feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Image_Uploads`
--
ALTER TABLE `Image_Uploads`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `LLM_Reports`
--
ALTER TABLE `LLM_Reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Patients`
--
ALTER TABLE `Patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Prompt_History`
--
ALTER TABLE `Prompt_History`
  MODIFY `prompt_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Users`
--
ALTER TABLE `Users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Clinical_Data`
--
ALTER TABLE `Clinical_Data`
  ADD CONSTRAINT `fk_clinical_data_patient` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_clinical_data_user` FOREIGN KEY (`user_id`) REFERENCES `Users` (`user_id`);

--
-- Constraints for table `Clinical_Data_Diagnoses`
--
ALTER TABLE `Clinical_Data_Diagnoses`
  ADD CONSTRAINT `fk_cdd_clinical_data` FOREIGN KEY (`clinical_data_id`) REFERENCES `Clinical_Data` (`clinical_data_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cdd_diagnoses` FOREIGN KEY (`diagnosis_id`) REFERENCES `Diagnoses` (`diagnosis_id`);

--
-- Constraints for table `Feedback`
--
ALTER TABLE `Feedback`
  ADD CONSTRAINT `fk_feedback_report` FOREIGN KEY (`report_id`) REFERENCES `LLM_Reports` (`report_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `Users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `Image_Uploads`
--
ALTER TABLE `Image_Uploads`
  ADD CONSTRAINT `fk_image_uploads_patient` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`) ON DELETE CASCADE;

--
-- Constraints for table `LLM_Reports`
--
ALTER TABLE `LLM_Reports`
  ADD CONSTRAINT `fk_llm_reports_clinical_data` FOREIGN KEY (`clinical_data_id`) REFERENCES `Clinical_Data` (`clinical_data_id`) ON DELETE CASCADE;

--
-- Constraints for table `Prompt_History`
--
ALTER TABLE `Prompt_History`
  ADD CONSTRAINT `fk_prompt_history_clinical_data` FOREIGN KEY (`clinical_data_id`) REFERENCES `Clinical_Data` (`clinical_data_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
