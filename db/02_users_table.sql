-- Users Table
-- Stores university procurement officers and admin users

USE lems_db;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    university_name VARCHAR(200),
    department VARCHAR(100),
    user_role ENUM('admin', 'procurement_officer') DEFAULT 'procurement_officer',
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
-- Delete existing admin if exists
DELETE FROM users WHERE email = 'admin@lems.com';

INSERT INTO users (full_name, email, password, user_role, status) 
VALUES ('System Admin', 'admin@lems.com', 'admin123', 'admin', 'active');
