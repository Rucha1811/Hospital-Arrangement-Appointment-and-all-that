-- Hospital Appointment Scheduling & Patient Record System
-- Database Schema

CREATE DATABASE IF NOT EXISTS hospital_system;
USE hospital_system;

-- Users table (patients, admins, doctors)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('patient', 'admin', 'doctor') NOT NULL DEFAULT 'patient',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Doctors table
CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATETIME NOT NULL,
    issue_description TEXT,
    status ENUM('Pending', 'Approved', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    UNIQUE KEY unique_appointment (doctor_id, appointment_date)
);

-- Cases table (patient case files)
CREATE TABLE IF NOT EXISTS cases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    diagnosis TEXT NOT NULL,
    prescription TEXT NOT NULL,
    follow_up_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
);

-- Insert sample doctors
INSERT INTO doctors (name, specialization) VALUES
('Dr. Sarah Johnson', 'Cardiology'),
('Dr. Michael Chen', 'Pediatrics'),
('Dr. Emily Rodriguez', 'Dermatology'),
('Dr. James Wilson', 'Orthopedics'),
('Dr. Lisa Anderson', 'Neurology');

-- NOTE: Password hashes are generated dynamically
-- For fresh setup, use reset_database.php instead of this SQL file
-- Or run these PHP commands to generate hashes:
-- password_hash('admin123', PASSWORD_DEFAULT)
-- password_hash('patient123', PASSWORD_DEFAULT)

-- Insert sample admin user (password: admin123)
-- Hash will be generated fresh by reset_database.php
INSERT INTO users (name, email, password_hash, role) VALUES
('Admin User', 'admin@hospital.com', '$2y$12$fcdyZLiEFRMsqvYrdXLX9.pTEvg.mIb5eYslgbXlJGOn0uPhAvxuu', 'admin');

-- Insert sample patient (password: patient123)
-- Hash will be generated fresh by reset_database.php
INSERT INTO users (name, email, password_hash, role) VALUES
('John Doe', 'patient@example.com', '$2y$12$kwyoqScLhMaupDawX1ocXue5p996mRqMIwzcnUb7SaE3QJaE1Eaoe', 'patient');

-- IMPORTANT: If passwords don't work, visit reset_database.php to recreate everything with fresh hashes
