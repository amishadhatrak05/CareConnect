-- ============================================================================
-- CareConnect – Clinic Management Portal
-- Relational Database Schema (MySQL / MariaDB 10.4+)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS careconnect_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE careconnect_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS system_logs;
DROP TABLE IF EXISTS clinical_notes;
DROP TABLE IF EXISTS prescriptions;
DROP TABLE IF EXISTS medical_history;
DROP TABLE IF EXISTS vitals;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS patients;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. users: Central authentication & role table
-- ----------------------------------------------------------------------------
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('patient', 'doctor', 'admin') NOT NULL DEFAULT 'patient',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. doctors: Doctor profile & clinic availability status
-- ----------------------------------------------------------------------------
CREATE TABLE doctors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    specialty VARCHAR(100) NOT NULL DEFAULT 'General Medicine',
    license_number VARCHAR(60) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    room_number VARCHAR(30) NOT NULL DEFAULT 'Room 101',
    experience_years TINYINT UNSIGNED NOT NULL DEFAULT 1,
    status ENUM('active', 'on-leave', 'inactive') NOT NULL DEFAULT 'active',
    bio TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_doctors_user_id (user_id),
    UNIQUE KEY uq_doctors_license (license_number),
    KEY idx_doctors_specialty (specialty),
    KEY idx_doctors_status (status),
    CONSTRAINT fk_doctors_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. patients: Patient demographics & emergency details
-- ----------------------------------------------------------------------------
CREATE TABLE patients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    date_of_birth DATE DEFAULT NULL,
    gender ENUM('male', 'female', 'other') DEFAULT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    blood_group VARCHAR(10) DEFAULT NULL,
    allergies TEXT DEFAULT NULL,
    emergency_contact_name VARCHAR(120) DEFAULT NULL,
    emergency_contact_phone VARCHAR(30) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_patients_user_id (user_id),
    CONSTRAINT fk_patients_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. appointments: Connects patients & doctors with slot-conflict constraint
-- ----------------------------------------------------------------------------
CREATE TABLE appointments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    doctor_id INT UNSIGNED NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    room VARCHAR(40) NOT NULL DEFAULT 'Room 101',
    mode ENUM('in-person', 'telehealth') NOT NULL DEFAULT 'in-person',
    status ENUM('upcoming', 'in-progress', 'completed', 'cancelled') NOT NULL DEFAULT 'upcoming',
    notes TEXT DEFAULT NULL,
    active_slot_key VARCHAR(80) GENERATED ALWAYS AS (
        CASE
            WHEN status <> 'cancelled' THEN CONCAT(doctor_id, ':', appointment_date, ':', appointment_time)
            ELSE NULL
        END
    ) STORED,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_appointments_active_slot (active_slot_key),
    KEY idx_appointments_patient_date (patient_id, appointment_date),
    KEY idx_appointments_doctor_date (doctor_id, appointment_date),
    KEY idx_appointments_status (status),
    CONSTRAINT fk_appointments_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_appointments_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctors(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. vitals: Patient physiological measurements
-- ----------------------------------------------------------------------------
CREATE TABLE vitals (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    systolic_bp SMALLINT UNSIGNED NOT NULL,
    diastolic_bp SMALLINT UNSIGNED NOT NULL,
    heart_rate SMALLINT UNSIGNED NOT NULL,
    blood_glucose DECIMAL(5,1) NOT NULL,
    weight_kg DECIMAL(5,2) NOT NULL,
    spo2 TINYINT UNSIGNED NOT NULL,
    recorded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_sample TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_vitals_patient_recorded (patient_id, recorded_at),
    CONSTRAINT fk_vitals_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. medical_history: Categorized patient clinical timeline
-- ----------------------------------------------------------------------------
CREATE TABLE medical_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    category ENUM('diagnosis', 'surgery', 'allergy', 'immunization', 'lab', 'vital') NOT NULL,
    title VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    is_sample TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_history_patient_cat_date (patient_id, category, event_date),
    CONSTRAINT fk_history_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. prescriptions: Medications prescribed by doctors to patients
-- ----------------------------------------------------------------------------
CREATE TABLE prescriptions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    doctor_id INT UNSIGNED NOT NULL,
    medicine_name VARCHAR(150) NOT NULL,
    dosage VARCHAR(80) NOT NULL,
    frequency VARCHAR(100) NOT NULL,
    refills_remaining TINYINT UNSIGNED NOT NULL DEFAULT 0,
    prescribed_date DATE NOT NULL,
    status ENUM('active', 'completed', 'discontinued') NOT NULL DEFAULT 'active',
    is_sample TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_prescriptions_patient (patient_id, status),
    KEY idx_prescriptions_doctor (doctor_id),
    CONSTRAINT fk_prescriptions_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_prescriptions_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctors(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. clinical_notes: Consultation diagnosis, treatment & follow-up notes
-- ----------------------------------------------------------------------------
CREATE TABLE clinical_notes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT UNSIGNED DEFAULT NULL,
    patient_id INT UNSIGNED NOT NULL,
    doctor_id INT UNSIGNED NOT NULL,
    diagnosis TEXT NOT NULL,
    treatment TEXT NOT NULL,
    follow_up TEXT DEFAULT NULL,
    is_sample TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_notes_patient_doctor (patient_id, doctor_id),
    CONSTRAINT fk_notes_appointment
        FOREIGN KEY (appointment_id) REFERENCES appointments(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_notes_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_notes_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctors(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. system_logs: Security & administrative audit trail
-- ----------------------------------------------------------------------------
CREATE TABLE system_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL,
    level ENUM('info', 'warning', 'error') NOT NULL DEFAULT 'info',
    action VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_logs_level_created (level, created_at),
    CONSTRAINT fk_logs_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
