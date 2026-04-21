-- Academic GPA Management System — Database Schema
-- Run this file once to initialize the database.

CREATE DATABASE IF NOT EXISTS gpa_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gpa_system;

CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,
    role        ENUM('admin','professor','student') NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE semesters (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    label         VARCHAR(20)  NOT NULL,          -- e.g. S1, S2
    academic_year VARCHAR(20)  NOT NULL,          -- e.g. 2024/2025
    is_active     BOOLEAN DEFAULT FALSE,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    semester_id INT          NOT NULL,
    name        VARCHAR(150) NOT NULL,
    credits     INT          NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (semester_id) REFERENCES semesters(id)
);

CREATE TABLE enrollments (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    student_id  INT NOT NULL,
    semester_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_enroll (student_id, semester_id),
    FOREIGN KEY (student_id)  REFERENCES users(id),
    FOREIGN KEY (semester_id) REFERENCES semesters(id)
);

CREATE TABLE assignments (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    professor_id INT NOT NULL,
    course_id    INT NOT NULL,
    semester_id  INT NOT NULL,
    assigned_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_assign (professor_id, course_id, semester_id),
    FOREIGN KEY (professor_id) REFERENCES users(id),
    FOREIGN KEY (course_id)    REFERENCES courses(id),
    FOREIGN KEY (semester_id)  REFERENCES semesters(id)
);

CREATE TABLE grades (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    student_id   INT            NOT NULL,
    course_id    INT            NOT NULL,
    semester_id  INT            NOT NULL,
    professor_id INT            NOT NULL,
    grade        DECIMAL(3,1)   NOT NULL,          -- 0.0 to 4.0
    entered_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_grade (student_id, course_id, semester_id),
    FOREIGN KEY (student_id)   REFERENCES users(id),
    FOREIGN KEY (course_id)    REFERENCES courses(id),
    FOREIGN KEY (semester_id)  REFERENCES semesters(id),
    FOREIGN KEY (professor_id) REFERENCES users(id)
);

CREATE TABLE gpa_records (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    student_id  INT           NOT NULL,
    semester_id INT           NOT NULL,
    gpa         DECIMAL(4,2)  NOT NULL,
    computed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_gpa (student_id, semester_id),
    FOREIGN KEY (student_id)  REFERENCES users(id),
    FOREIGN KEY (semester_id) REFERENCES semesters(id)
);

-- Seed: default admin account  (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@university.dz',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
