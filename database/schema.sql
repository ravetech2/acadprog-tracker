CREATE DATABASE IF NOT EXISTS acadprog_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE acadprog_tracker;
CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    username VARCHAR(40) NOT NULL UNIQUE,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;
CREATE TABLE requirements(
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    instructions TEXT,
    deadline DATE NOT NULL,
    attachment_file VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(teacher_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE = InnoDB;
CREATE TABLE assignments(
    id INT AUTO_INCREMENT PRIMARY KEY,
    requirement_id INT NOT NULL,
    student_id INT NOT NULL,
    status ENUM('pending', 'received', 'revise', 'completed') NOT NULL DEFAULT 'pending',
    teacher_note TEXT,
    score DECIMAL(6, 2) DEFAULT NULL,
    submission_file VARCHAR(255) DEFAULT NULL,
    submitted_at DATETIME DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_assignment(requirement_id, student_id),
    FOREIGN KEY(requirement_id) REFERENCES requirements(id) ON DELETE CASCADE,
    FOREIGN KEY(student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE = InnoDB;