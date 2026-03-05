CREATE DATABASE IF NOT EXISTS pharmacy_survey;
USE pharmacy_survey;

CREATE TABLE IF NOT EXISTS branches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch_name VARCHAR(255) NOT NULL,
    branch_slug VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch_id INT NOT NULL,
    question_1_answer VARCHAR(50) NOT NULL,
    question_2_answer VARCHAR(50) NOT NULL,
    question_3_answer VARCHAR(50) NOT NULL,
    question_4_answer VARCHAR(50) NOT NULL,
    comment TEXT NULL,
    phone VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert dummy branches for testing
INSERT INTO branches (branch_name, branch_slug) VALUES
('Main Branch', 'main-branch'),
('City Center', 'city-center'),
('North Side', 'north-side');

-- Insert default admin account (Username: admin, Password: password)
-- The password hash was generated using password_hash('password', PASSWORD_DEFAULT)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
