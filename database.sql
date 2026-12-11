CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(25) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('patient','doctor','admin') NOT NULL DEFAULT 'patient',
 status ENUM('pending','active','suspended') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_role_status(role,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE appointments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 patient_id BIGINT UNSIGNED NOT NULL,
 doctor_id BIGINT UNSIGNED NULL,
 specialty VARCHAR(120) NOT NULL,
 appointment_date DATE NOT NULL,
 note TEXT NULL,
 status ENUM('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_appt_patient FOREIGN KEY(patient_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_appt_doctor FOREIGN KEY(doctor_id) REFERENCES users(id) ON DELETE SET NULL,
 INDEX idx_patient_date(patient_id,appointment_date), INDEX idx_doctor_date(doctor_id,appointment_date), INDEX idx_status(status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS payments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 appointment_id BIGINT UNSIGNED NOT NULL,
 patient_id BIGINT UNSIGNED NOT NULL,
 tran_id VARCHAR(30) NOT NULL UNIQUE,
 amount DECIMAL(10,2) NOT NULL,
 currency CHAR(3) NOT NULL DEFAULT 'BDT',
 status ENUM('initiated','pending','paid','failed','cancelled','review') NOT NULL DEFAULT 'initiated',
 val_id VARCHAR(80) NULL,
 gateway_payload JSON NULL,
 paid_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_payment_appointment FOREIGN KEY(appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
 CONSTRAINT fk_payment_patient FOREIGN KEY(patient_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_payment_patient(patient_id,created_at), INDEX idx_payment_status(status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS medical_records (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 patient_id BIGINT UNSIGNED NOT NULL,
 uploaded_by BIGINT UNSIGNED NOT NULL,
 title VARCHAR(160) NOT NULL,
 record_type VARCHAR(60) NOT NULL,
 original_name VARCHAR(255) NOT NULL,
 stored_name VARCHAR(80) NOT NULL UNIQUE,
 mime_type VARCHAR(100) NOT NULL,
 byte_size INT UNSIGNED NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_record_patient FOREIGN KEY(patient_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_record_uploader FOREIGN KEY(uploaded_by) REFERENCES users(id) ON DELETE RESTRICT,
 INDEX idx_record_patient(patient_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 actor_id BIGINT UNSIGNED NULL,
 action VARCHAR(100) NOT NULL,
 entity_type VARCHAR(60) NULL,
 entity_id BIGINT UNSIGNED NULL,
 ip_hash CHAR(64) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_audit_actor(actor_id,created_at), INDEX idx_audit_action(action,created_at),
 CONSTRAINT fk_audit_actor FOREIGN KEY(actor_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_attempts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 email_hash CHAR(64) NOT NULL, ip_hash CHAR(64) NOT NULL, attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_login_attempts(email_hash,ip_hash,attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
