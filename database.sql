-- Create database
CREATE DATABASE IF NOT EXISTS student_management_system;
USE student_management_system;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO users (username, password, full_name, email) VALUES
('admin', '$2y$10$YoeVXqbBppiVk/haBEztjelh2WOCuX64WPNo22nKRE8VWRbA4rkoq', 'Administrator', 'admin@sms.com');

-- Create classes table
CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(100) NOT NULL,
    section VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_class_section (class_name, section)
);

-- Create students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    student_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    class_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
);

-- Create grades table with comprehensive grading system
CREATE TABLE IF NOT EXISTS grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,

    -- Prelim Period
    prelim_course_output DECIMAL(5,2) DEFAULT 0,
    prelim_examination DECIMAL(5,2) DEFAULT 0,
    prelim_total DECIMAL(5,2) DEFAULT 0,

    -- Midterm Period
    midterm_course_output DECIMAL(5,2) DEFAULT 0,
    midterm_examination DECIMAL(5,2) DEFAULT 0,
    midterm_total DECIMAL(5,2) DEFAULT 0,

    -- Finals Period
    finals_course_output DECIMAL(5,2) DEFAULT 0,
    finals_examination DECIMAL(5,2) DEFAULT 0,
    finals_total DECIMAL(5,2) DEFAULT 0,

    -- Overall Grades
    gwa DECIMAL(5,2) DEFAULT 0,
    letter_grade VARCHAR(10) DEFAULT '',
    remarks VARCHAR(20) DEFAULT 'PENDING',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_subject (student_id, subject)
);

