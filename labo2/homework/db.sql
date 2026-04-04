-- ===================================================
-- GPA Calculator — MySQL Database Schema
-- ===================================================

CREATE DATABASE IF NOT EXISTS gpa_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gpa_db;

-- جدول حفظ نتائج الطلاب
CREATE TABLE IF NOT EXISTS results (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    semester     VARCHAR(50)  NOT NULL,
    gpa          DECIMAL(4,2) NOT NULL,
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP
);

-- جدول تفاصيل المواد لكل نتيجة
CREATE TABLE IF NOT EXISTS result_courses (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    result_id   INT          NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    credits     FLOAT        NOT NULL,
    grade       FLOAT        NOT NULL,
    weighted    FLOAT        NOT NULL,
    FOREIGN KEY (result_id) REFERENCES results(id) ON DELETE CASCADE
);
