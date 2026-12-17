CREATE DATABASE IF NOT EXISTS `citizen_complaint_system`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `citizen_complaint_system`;

-- 1. Institutions
CREATE TABLE institutions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE,
    code VARCHAR(30) NOT NULL UNIQUE,
    description TEXT NULL,
    email VARCHAR(120) NULL,
    phone VARCHAR(30) NULL,
    address VARCHAR(200) NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Departments
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (institution_id) REFERENCES institutions(id) ON DELETE CASCADE,
    UNIQUE KEY uq_inst_dept (institution_id, name)
) ENGINE=InnoDB;

-- 3. Users (Citizens, Officers, Admins)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    national_id VARCHAR(30) NULL,
    district VARCHAR(80) NULL,
    sector VARCHAR(80) NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('citizen','officer','admin') NOT NULL DEFAULT 'citizen',
    institution_id INT NULL,
    department_id INT NULL,
    status ENUM('active','suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (institution_id) REFERENCES institutions(id) ON DELETE SET NULL,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

-- 4. Complaint Categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    description VARCHAR(255) NULL,
    default_institution_id INT NULL,
    sla_days INT NOT NULL DEFAULT 7,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (default_institution_id) REFERENCES institutions(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. Complaints
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference_number VARCHAR(25) NOT NULL UNIQUE,
    citizen_id INT NOT NULL,
    category_id INT NOT NULL,
    institution_id INT NULL,
    department_id INT NULL,
    assigned_officer_id INT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    location_text VARCHAR(255) NOT NULL,
    district VARCHAR(80) NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    priority ENUM('low','medium','high','urgent') DEFAULT 'medium',
    status ENUM(
        'Submitted','Under Review','Assigned','Under Investigation',
        'Resolved','Closed','Rejected','Reopened','Escalated'
    ) DEFAULT 'Submitted',
    due_date DATE NULL,
    resolved_at TIMESTAMP NULL,
    event_hash VARCHAR(64) NULL COMMENT 'Reserved for future blockchain SHA-256 anchoring',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (citizen_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (institution_id) REFERENCES institutions(id) ON DELETE SET NULL,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_officer_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_complaints_status (status),
    INDEX idx_complaints_ref (reference_number),
    INDEX idx_complaints_due (due_date)
) ENGINE=InnoDB;

-- 6. Complaint Evidence
CREATE TABLE complaint_evidence (
    id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT NOT NULL,
    uploaded_by INT NOT NULL,
    evidence_type ENUM('submission','resolution','investigation') DEFAULT 'submission',
    original_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    file_size INT NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Complaint Assignments
CREATE TABLE complaint_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT NOT NULL,
    assigned_by INT NOT NULL,
    officer_id INT NULL,
    department_id INT NULL,
    note TEXT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id),
    FOREIGN KEY (officer_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 8. Complaint Updates (Immutable History)
CREATE TABLE complaint_updates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT NOT NULL,
    updated_by INT NOT NULL,
    previous_status VARCHAR(40) NULL,
    new_status VARCHAR(40) NOT NULL,
    comment TEXT NOT NULL,
    is_public TINYINT(1) DEFAULT 1,
    previous_hash VARCHAR(64) NULL COMMENT 'Reserved for future blockchain hash chain',
    event_hash VARCHAR(64) NULL COMMENT 'Reserved for future blockchain hash chain',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- 9. Notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    complaint_id INT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    INDEX idx_notif_user_read (user_id, is_read)
) ENGINE=InnoDB;

-- 10. Feedback
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT NOT NULL UNIQUE,
    citizen_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    FOREIGN KEY (citizen_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 11. Audit Logs
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(60) NULL,
    entity_id INT NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    event_hash VARCHAR(64) NULL COMMENT 'Reserved for future blockchain anchoring',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_audit_action (action)
) ENGINE=InnoDB;

-- 12. Contact Messages
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed Data
INSERT INTO institutions (name, code, description, email, phone, address) VALUES
('Rwanda Transport Development Agency', 'RTDA', 'Road infrastructure construction and maintenance.', 'info@rtda.gov.rw', '252500001', 'Kigali, Rwanda'),
('Water and Sanitation Corporation', 'WASAC', 'Public water supply and sanitation services.', 'info@wasac.rw', '5777', 'Nyarugenge, Kigali'),
('Rwanda Energy Group', 'REG', 'Electricity generation, transmission, and distribution.', 'info@reg.rw', '2727', 'Nyarugenge, Kigali'),
('City of Kigali', 'CoK', 'Urban planning, waste management, and local administration.', 'info@kigalicity.gov.rw', '3260', 'KN 3 Ave, Kigali'),
('Ministry of Health', 'MoH', 'Public healthcare facilities and medical services.', 'info@moh.gov.rw', '114', 'Kicukiro, Kigali');

INSERT INTO departments (institution_id, name, description) VALUES
(1, 'Road Maintenance Unit', 'Pothole repairs, drainage, and road safety.'),
(2, 'Water Distribution Operations', 'Pipe bursts, outages, and water quality.'),
(3, 'Grid Maintenance & Connections', 'Power outages and transformer issues.'),
(4, 'Urban Hygiene & Environment', 'Waste collection and environmental compliance.'),
(4, 'Civil Registration & Local Services', 'Sector/cell administrative service delivery.'),
(5, 'Health Center Quality Assurance', 'Service standards at public health centers.');

-- All demo accounts use password: Password@123
INSERT INTO users (full_name, email, phone, national_id, district, sector, password_hash, role, institution_id, department_id) VALUES
('System Administrator', 'admin@ccps.gov.rw', '0788000001', '1199080000000001', 'Nyarugenge', 'Nyarugenge', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL),
('Eric Mugisha', 'officer.infra@ccps.gov.rw', '0788000002', '1199280000000002', 'Gasabo', 'Kimironko', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'officer', 1, 1),
('Grace Uwimana', 'officer.wasac@ccps.gov.rw', '0788000003', '1199380000000003', 'Nyarugenge', 'Nyamirambo', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'officer', 2, 2),
('Jean Bosco Karenzi', 'jean.k@example.rw', '0788123456', '1199880012345678', 'Nyarugenge', 'Nyarugenge', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'citizen', NULL, NULL);

INSERT INTO categories (name, description, default_institution_id, sla_days) VALUES
('Infrastructure and Roads', 'Potholes, damaged bridges, street lighting, and drainage.', 1, 10),
('Water Supply', 'Burst pipes, prolonged water outages, and billing disputes.', 2, 5),
('Electricity Services', 'Power blackouts, fallen poles, and meter faults.', 3, 4),
('Healthcare Services', 'Clinic delays, medicine stockouts, and patient care issues.', 5, 5),
('Education Services', 'School infrastructure, staffing, and public education quality.', NULL, 14),
('Local Administration', 'Irembo/sector delays, civil documents, and citizen service.', 4, 7),
('Environmental Management', 'Illegal dumping, sanitation, and noise pollution.', 4, 7),
('Corruption and Misconduct', 'Bribery reports and public officer misconduct.', NULL, 5),
('Public Transportation', 'Bus delays, safety violations, and fare issues.', 1, 7),
('Other Public Services', 'Any other public service concern not listed above.', NULL, 10);

INSERT INTO complaints (reference_number, citizen_id, category_id, institution_id, department_id, assigned_officer_id, title, description, location_text, district, priority, status, due_date) VALUES
('CMP-2026-000001', 4, 1, 1, 1, 2, 'Severe Potholes Near Nyabugogo Bus Park', 'Multiple deep potholes at the main entrance are slowing buses and damaging vehicles.', 'Nyabugogo Main Road, near Taxi Park', 'Nyarugenge', 'high', 'Under Investigation', DATE_ADD(CURDATE(), INTERVAL 6 DAY)),
('CMP-2026-000002', 4, 2, 2, 2, 3, 'Three-Day Water Outage in Biryogo', 'Our neighborhood has had no running water since Tuesday morning despite regular billing.', 'Biryogo Cell, KN 112 St', 'Nyarugenge', 'urgent', 'Assigned', DATE_ADD(CURDATE(), INTERVAL 2 DAY));

INSERT INTO complaint_updates (complaint_id, updated_by, previous_status, new_status, comment, is_public) VALUES
(1, 4, NULL, 'Submitted', 'Complaint submitted by citizen.', 1),
(1, 1, 'Submitted', 'Assigned', 'Assigned to RTDA Road Maintenance Unit.', 1),
(1, 2, 'Assigned', 'Under Investigation', 'Engineering inspection team dispatched to Nyabugogo.', 1),
(2, 4, NULL, 'Submitted', 'Complaint submitted by citizen.', 1),
(2, 1, 'Submitted', 'Assigned', 'Assigned to WASAC Water Distribution Operations.', 1);

INSERT INTO notifications (user_id, complaint_id, title, message) VALUES
(4, 1, 'Complaint Under Investigation', 'Your complaint CMP-2026-000001 is now under investigation by RTDA.'),
(2, 1, 'New Complaint Assigned', 'You have been assigned CMP-2026-000001.'),
(3, 2, 'New Complaint Assigned', 'You have been assigned CMP-2026-000002.');
