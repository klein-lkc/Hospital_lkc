-- Database and table setup for Hospital Appointment System
-- Student: LENDZONDZO KLEIN | Reg No: 27226

CREATE DATABASE IF NOT EXISTS `27226_LENDZONDZO_KLEIN_hospital`
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE `27226_LENDZONDZO_KLEIN_hospital`;

CREATE TABLE IF NOT EXISTS `appointments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `patient_name` VARCHAR(100) NOT NULL,
    `phone_number` VARCHAR(20) NOT NULL,
    `gender` VARCHAR(10) NOT NULL,
    `age` INT NOT NULL,
    `department` VARCHAR(100) NOT NULL,
    `doctor_name` VARCHAR(100) NOT NULL,
    `appointment_date` DATE NOT NULL,
    `appointment_time` TIME NOT NULL,
    `symptoms` TEXT NOT NULL,
    `status` VARCHAR(30) NOT NULL DEFAULT 'Pending',
    `student_identifier` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
