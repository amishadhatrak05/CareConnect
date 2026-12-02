-- ============================================================================
-- CareConnect – Fictional Seed Data for Testing & Demonstration
-- Note: All names, emails, and clinical records below are 100% fictional.
-- Demo Passwords:
--   Admin   (admin@careconnect.test)   : Admin@123
--   Doctor  (doctor@careconnect.test)  : Doctor@123
--   Patient (patient@careconnect.test) : Patient@123
-- ============================================================================

USE careconnect_db;

START TRANSACTION;

-- Users (IDs 1..7)
INSERT INTO users (id, full_name, email, password_hash, role, is_active) VALUES
(1, 'Aarav Mehta', 'admin@careconnect.test', '$2y$10$gMuYcg1sVe.cUAf6SlM9weE8c4wDTRHqWHrh8blB8PNVaja1mBLZe', 'admin', 1),
(2, 'Dr. Elena Vance', 'doctor@careconnect.test', '$2y$10$jOlwCZeZcX7y4SaQ0i/kP.UUMD4WtL0hRuyQL7OqG2y6If58RYRjC', 'doctor', 1),
(3, 'Dr. Marcus Reid', 'dr.reid@careconnect.test', '$2y$10$jOlwCZeZcX7y4SaQ0i/kP.UUMD4WtL0hRuyQL7OqG2y6If58RYRjC', 'doctor', 1),
(4, 'Dr. Priya Nair', 'dr.nair@careconnect.test', '$2y$10$jOlwCZeZcX7y4SaQ0i/kP.UUMD4WtL0hRuyQL7OqG2y6If58RYRjC', 'doctor', 1),
(5, 'Maya Patel', 'patient@careconnect.test', '$2y$10$yPktWHNXQEpaKiJUneKWo.NYiLf1YFOhwjzflbg29MVCA/7sfDHK6', 'patient', 1),
(6, 'Rohan Kulkarni', 'rohan.k@careconnect.test', '$2y$10$yPktWHNXQEpaKiJUneKWo.NYiLf1YFOhwjzflbg29MVCA/7sfDHK6', 'patient', 1),
(7, 'Neha Joshi', 'neha.j@careconnect.test', '$2y$10$yPktWHNXQEpaKiJUneKWo.NYiLf1YFOhwjzflbg29MVCA/7sfDHK6', 'patient', 1);

-- Doctors (IDs 1..3)
INSERT INTO doctors (id, user_id, specialty, license_number, phone, room_number, experience_years, status, bio) VALUES
(1, 2, 'Cardiology', 'MED-CARD-4012', '+91-98200-11201', 'Room 204', 11, 'active', 'Senior cardiologist focusing on preventive heart health, hypertension management, and non-invasive diagnostics.'),
(2, 3, 'Dermatology', 'MED-DERM-3398', '+91-98200-11202', 'Room 108', 8, 'on-leave', 'Clinical dermatologist specializing in eczema, allergy patch testing, and skin wellness.'),
(3, 4, 'General Medicine', 'MED-GEN-5190', '+91-98200-11203', 'Room 112', 9, 'active', 'Primary care physician providing routine checkups, metabolic screening, and chronic care coordination.');

-- Patients (IDs 1..3)
INSERT INTO patients (id, user_id, date_of_birth, gender, phone, blood_group, allergies, emergency_contact_name, emergency_contact_phone) VALUES
(1, 5, '1996-05-14', 'female', '+91-98111-44001', 'O+', 'Pollen, Penicillin', 'Kiran Patel', '+91-98111-44099'),
(2, 6, '1991-11-03', 'male', '+91-98111-44002', 'B+', 'None reported', 'Sneha Kulkarni', '+91-98111-44088'),
(3, 7, '1988-02-22', 'female', '+91-98111-44003', 'A+', 'Sulfa drugs', 'Vikram Joshi', '+91-98111-44077');

-- Appointments (relative to CURDATE() so schedules always appear current)
INSERT INTO appointments (id, patient_id, doctor_id, appointment_date, appointment_time, room, mode, status, notes) VALUES
(1, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:30:00', 'Room 204', 'in-person', 'upcoming', 'Follow-up blood pressure and lipid review.'),
(2, 1, 3, DATE_ADD(CURDATE(), INTERVAL 4 DAY), '15:00:00', 'Telehealth', 'telehealth', 'upcoming', 'Annual wellness check-in.'),
(3, 1, 1, DATE_SUB(CURDATE(), INTERVAL 12 DAY), '09:30:00', 'Room 204', 'in-person', 'completed', 'Routine ECG and hypertension evaluation.'),
(4, 2, 1, CURDATE(), '10:00:00', 'Room 204', 'in-person', 'in-progress', 'Morning cardiac consultation and pulse assessment.'),
(5, 3, 1, CURDATE(), '11:30:00', 'Telehealth', 'telehealth', 'upcoming', 'Medication refill consultation.'),
(6, 2, 3, CURDATE(), '14:00:00', 'Room 112', 'in-person', 'upcoming', 'Fasting glucose test review.'),
(7, 3, 1, DATE_SUB(CURDATE(), INTERVAL 5 DAY), '16:00:00', 'Room 204', 'in-person', 'cancelled', 'Patient rescheduled to telehealth slot.');

-- Vitals (sample physiological trend for Maya Patel & Rohan Kulkarni)
INSERT INTO vitals (patient_id, systolic_bp, diastolic_bp, heart_rate, blood_glucose, weight_kg, spo2, recorded_at, is_sample) VALUES
(1, 122, 80, 76, 98.0, 61.80, 98, DATE_SUB(NOW(), INTERVAL 25 DAY), 1),
(1, 120, 78, 74, 95.5, 61.50, 99, DATE_SUB(NOW(), INTERVAL 18 DAY), 1),
(1, 124, 79, 75, 99.0, 61.60, 98, DATE_SUB(NOW(), INTERVAL 10 DAY), 1),
(1, 118, 76, 72, 94.0, 61.20, 99, DATE_SUB(NOW(), INTERVAL 2 DAY), 1),
(2, 132, 86, 80, 112.0, 74.50, 97, DATE_SUB(NOW(), INTERVAL 3 DAY), 1),
(3, 116, 74, 70, 91.0, 58.00, 99, DATE_SUB(NOW(), INTERVAL 4 DAY), 1);

-- Medical History
INSERT INTO medical_history (patient_id, category, title, description, event_date, is_sample) VALUES
(1, 'lab', 'Annual Lipid Panel', 'Total cholesterol 174 mg/dL, HDL 58 mg/dL. Within optimal reference range.', DATE_SUB(CURDATE(), INTERVAL 14 DAY), 1),
(1, 'diagnosis', 'Seasonal Allergic Rhinitis', 'Mild seasonal pollen sensitivity managed with non-drowsy antihistamine.', DATE_SUB(CURDATE(), INTERVAL 40 DAY), 1),
(1, 'immunization', 'Influenza Seasonal Vaccine', 'Annual quadrivalent influenza immunization administered without reaction.', DATE_SUB(CURDATE(), INTERVAL 90 DAY), 1),
(1, 'allergy', 'Penicillin Sensitivity Noted', 'Documented mild rash response in prior antibiotic course; avoid beta-lactams.', DATE_SUB(CURDATE(), INTERVAL 240 DAY), 1),
(2, 'lab', 'HbA1c Screening', 'HbA1c measured at 5.9%; advised balanced diet and morning walk routine.', DATE_SUB(CURDATE(), INTERVAL 20 DAY), 1),
(3, 'diagnosis', 'Vitamin D Deficiency', 'Prescribed weekly cholecalciferol supplementation for 8 weeks.', DATE_SUB(CURDATE(), INTERVAL 30 DAY), 1);

-- Prescriptions
INSERT INTO prescriptions (patient_id, doctor_id, medicine_name, dosage, frequency, refills_remaining, prescribed_date, status, is_sample) VALUES
(1, 1, 'Loratadine', '10 mg', 'Once daily as needed', 2, DATE_SUB(CURDATE(), INTERVAL 40 DAY), 'active', 1),
(1, 3, 'Vitamin D3 (Cholecalciferol)', '1000 IU', 'Once daily after breakfast', 3, DATE_SUB(CURDATE(), INTERVAL 20 DAY), 'active', 1),
(1, 1, 'Omega-3 Fish Oil', '1000 mg', 'Once daily with dinner', 1, DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'active', 1),
(2, 1, 'Atorvastatin', '10 mg', 'Once nightly', 2, DATE_SUB(CURDATE(), INTERVAL 15 DAY), 'active', 1),
(3, 3, 'Ferrous Sulfate', '325 mg', 'Once daily', 1, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'active', 1);

-- Clinical Notes
INSERT INTO clinical_notes (appointment_id, patient_id, doctor_id, diagnosis, treatment, follow_up, is_sample) VALUES
(3, 1, 1, 'Normotensive resting reading with normal sinus rhythm on ECG.', 'Continue balanced sodium intake, 30 min brisk walking 5x/week, and Omega-3 supplementation.', 'Review home BP log in 2 weeks.', 1),
(NULL, 2, 1, 'Borderline elevated resting BP (132/86 mmHg).', 'Reinforce DASH diet, reduce caffeine after 2 PM, continue Atorvastatin 10 mg.', 'Re-check BP during morning consultation.', 1);

-- System Audit Logs
INSERT INTO system_logs (user_id, level, action, message, ip_address, created_at) VALUES
(1, 'info', 'SYSTEM_SEED', 'CareConnect initial fictional demo dataset initialized.', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(1, 'info', 'DOCTOR_STATUS_UPDATE', 'Updated Dr. Marcus Reid status to on-leave.', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(NULL, 'warning', 'AUTH_LOGIN_FAILED', 'Failed login attempt detected for unrecognized email address.', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 35 MINUTE)),
(5, 'info', 'VITALS_LOGGED', 'Patient Maya Patel recorded baseline vitals entry.', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 15 MINUTE)),
(NULL, 'error', 'ACCESS_DENIED', 'Blocked unauthorized access attempt to protected admin route.', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 5 MINUTE));

COMMIT;
