-- SIMPLE Examination System Database

CREATE DATABASE IF NOT EXISTS exam_system;
USE exam_system;

-- Drop existing tables
DROP TABLE IF EXISTS exam_registrations;
DROP TABLE IF EXISTS results;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS users;

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role VARCHAR(10),
    name VARCHAR(100)
);

-- Students Table
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    roll_number VARCHAR(20) UNIQUE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Subjects Table
CREATE TABLE subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    code VARCHAR(20)
);

-- Semesters Table
CREATE TABLE semesters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    semester_name VARCHAR(50),
    year INT,
    status VARCHAR(20) DEFAULT 'open'
);

-- Exam Registrations Table
CREATE TABLE exam_registrations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    subject_id INT,
    semester_id INT,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (semester_id) REFERENCES semesters(id),
    UNIQUE KEY unique_registration (student_id, subject_id, semester_id)
);

-- Results Table
CREATE TABLE results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    subject_id INT,
    marks INT,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);

-- Insert Default Admin
INSERT INTO users (username, password, role, name) VALUES 
('admin', MD5('admin123'), 'admin', 'Admin');

-- Insert Sample Subjects
INSERT INTO subjects (name, code) VALUES 
('Mathematics', 'MATH101'),
('English', 'ENG101'),
('Science', 'SCI101');

-- Insert Sample Semesters
INSERT INTO semesters (semester_name, year, status) VALUES 
('Spring 2024', 2024, 'open'),
('Fall 2024', 2024, 'open'),
('sem 3.1', 2023, 'open');
