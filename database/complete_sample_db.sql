-- =============================================================================
-- BrgySync — complete sample database
-- =============================================================================
--
-- Recommended database name: complete_sample_db
--
-- Local XAMPP: create database `complete_sample_db` in phpMyAdmin, select it,
-- then Import this file (this script has no CREATE DATABASE).
--
-- Shared hosting: use the database name from your panel, then Import here.
--
-- After import, set config/database.php $dbname to match (e.g. complete_sample_db).
--
-- Sample officer: username admin / password admin123
-- Sample resident: username juandelacruz / password resident123
--
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS receipts;
DROP TABLE IF EXISTS document_requests;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS blotter_cases;
DROP TABLE IF EXISTS residents;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS households;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- Core tables (structure matches BrgySync PHP modules)
-- ---------------------------------------------------------------------------

CREATE TABLE households (
    household_id INT AUTO_INCREMENT PRIMARY KEY,
    household_name VARCHAR(100) DEFAULT NULL,
    address TEXT,
    KEY idx_households_name (household_name(50))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE residents (
    resident_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    username VARCHAR(50) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    password VARCHAR(255) DEFAULT NULL,
    birthdate DATE DEFAULT NULL,
    gender ENUM('Male','Female','Other') DEFAULT NULL,
    civil_status ENUM('Single','Married','Widowed','Separated') DEFAULT NULL,
    address TEXT,
    contact_number VARCHAR(15) DEFAULT NULL,
    voter_status TINYINT(1) NOT NULL DEFAULT 0,
    four_ps_status TINYINT(1) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_residents_username (username),
    UNIQUE KEY uq_residents_email (email),
    KEY idx_residents_name (last_name, first_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    position ENUM('Barangay Captain','Secretary','Treasurer') NOT NULL,
    email_verified TINYINT(1) NOT NULL DEFAULT 0,
    verification_token VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_token_expiry TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blotter_cases (
    case_id INT AUTO_INCREMENT PRIMARY KEY,
    complainant VARCHAR(100) NOT NULL DEFAULT '',
    respondent VARCHAR(100) NOT NULL DEFAULT '',
    incident_type VARCHAR(100) DEFAULT NULL,
    location TEXT,
    incident_details TEXT,
    incident_date DATE DEFAULT NULL,
    status ENUM('Open','Investigating','Closed','Resolved') NOT NULL DEFAULT 'Open',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_blotter_status (status),
    KEY idx_blotter_incident_date (incident_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE document_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    resident_id INT NOT NULL,
    document_type ENUM(
        'Barangay Clearance',
        'Certificate of Indigency',
        'Certificate of Residency',
        'Business Permit Clearance'
    ) NOT NULL,
    purpose TEXT,
    status VARCHAR(50) NOT NULL DEFAULT 'Pending',
    request_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    release_date DATE DEFAULT NULL,
    qr_code VARCHAR(255) DEFAULT NULL,
    notes TEXT,
    document_file VARCHAR(255) DEFAULT NULL,
    file_uploaded_by VARCHAR(100) DEFAULT NULL,
    file_uploaded_date DATETIME DEFAULT NULL,
    digital_signature VARCHAR(255) DEFAULT NULL,
    expiration_date DATE DEFAULT NULL,
    CONSTRAINT fk_doc_resident FOREIGN KEY (resident_id) REFERENCES residents (resident_id) ON DELETE CASCADE,
    KEY idx_doc_status (status),
    KEY idx_doc_request_date (request_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('Income','Expense') DEFAULT NULL,
    resident_id INT DEFAULT NULL,
    payment_type VARCHAR(100) NOT NULL DEFAULT '',
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description TEXT,
    payment_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tx_resident FOREIGN KEY (resident_id) REFERENCES residents (resident_id) ON DELETE SET NULL,
    KEY idx_tx_payment_date (payment_date),
    KEY idx_tx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE receipts (
    receipt_id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT NOT NULL,
    receipt_number VARCHAR(50) NOT NULL,
    receipt_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_receipts_number (receipt_number),
    CONSTRAINT fk_receipt_tx FOREIGN KEY (transaction_id) REFERENCES transactions (transaction_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Sample rows
-- ---------------------------------------------------------------------------

INSERT INTO households (household_name, address) VALUES
('Dela Cruz Household', '123 Rizal St., Purok 1'),
('Santos Household', '456 Bonifacio Ave., Purok 2');

-- Password: resident123 (bcrypt)
INSERT INTO residents (
    first_name, last_name, username, email, password, birthdate, gender, civil_status,
    address, contact_number, voter_status, four_ps_status, status
) VALUES
(
    'Juan', 'Dela Cruz', 'juandelacruz', 'juan.dc@example.com',
    '$2y$10$D.RoOKf2BqT3deBbf/A7DOTA1tbGtvKL8O0BsVK2JZOU2vxIRiSkS',
    '1990-05-15', 'Male', 'Married',
    '123 Rizal St., Purok 1', '09123456789', 1, 0, 'active'
),
(
    'Maria', 'Santos', 'mariasantos', 'maria.s@example.com',
    '$2y$10$D.RoOKf2BqT3deBbf/A7DOTA1tbGtvKL8O0BsVK2JZOU2vxIRiSkS',
    '1985-08-22', 'Female', 'Single',
    '456 Bonifacio Ave., Purok 2', '09876543210', 1, 1, 'active'
),
(
    'Pedro', 'Reyes', NULL, NULL, NULL,
    '1978-03-10', 'Male', 'Married',
    '789 Mabini Rd., Purok 3', '09111222333', 0, 0, 'active'
);

-- Password: admin123 (bcrypt)
INSERT INTO users (username, email, password, position, email_verified) VALUES
(
    'admin',
    'admin@barangay.local',
    '$2y$10$0mEwbva0RIfbdiofcEFMBeIHI1gxCpf0QcnB4LXAAlg5/TAf0XFv6',
    'Barangay Captain',
    1
);

INSERT INTO blotter_cases (complainant, respondent, incident_type, location, incident_details, incident_date, status) VALUES
(
    'Juan Dela Cruz', 'Unknown', 'Noise complaint',
    'Purok 1', 'Loud music past midnight on weekends.', '2026-04-01', 'Investigating'
),
(
    'Barangay Tanod', 'Vendor X', 'Illegal vending',
    'Market area', 'Unregistered stall blocking pedestrian lane.', '2026-04-10', 'Open'
);

INSERT INTO document_requests (
    resident_id, document_type, purpose, status, qr_code, notes
) VALUES
(1, 'Barangay Clearance', 'Local employment requirement', 'Pending', NULL, NULL),
(1, 'Certificate of Residency', 'School enrollment', 'Processing', NULL, NULL),
(2, 'Certificate of Indigency', 'Medical assistance', 'Completed', 'SAMPLE-QR-REQ-3', 'Released to resident.');

INSERT INTO transactions (type, resident_id, payment_type, amount, description) VALUES
('Income', 1, 'Document fee', 50.00, 'Barangay clearance processing'),
('Income', 2, 'Garbage fee', 100.00, 'Monthly collection'),
('Expense', NULL, 'Office supplies', 350.75, 'Bond paper and ink');

INSERT INTO receipts (transaction_id, receipt_number) VALUES
(1, 'R-20260421-1'),
(2, 'R-20260421-2'),
(3, 'V-20260421-3');

SELECT 'BrgySync complete sample database import finished.' AS message;
