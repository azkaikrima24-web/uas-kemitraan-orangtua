CREATE DATABASE IF NOT EXISTS uas_kemitraan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uas_kemitraan;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(60) NULL UNIQUE,
 password VARCHAR(255) NULL,
 name VARCHAR(120) NOT NULL,
 role ENUM('admin','user') NOT NULL,
 student_id INT NULL,
 phone VARCHAR(30) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE students (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nisn VARCHAR(20) NOT NULL UNIQUE,
 name VARCHAR(120) NOT NULL,
 class_name VARCHAR(30) NOT NULL,
 phone_parent VARCHAR(30) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE survey_answers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 answers_json LONGTEXT NOT NULL,
 suggestion TEXT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT fk_survey_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
INSERT INTO students(nisn,name,class_name,phone_parent) VALUES
('0098765432','Contoh Siswa Satu','VII-A','081234567890'),
('0098765433','Contoh Siswa Dua','VIII-B','081234567891');
-- Password admin demo: password
INSERT INTO users(username,password,name,role) VALUES
('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uHEG5e6.i','Administrator','admin');
-- Akun orang tua demo: NISN 0098765432 dan HP 081234567890
INSERT INTO users(name,role,student_id,phone) VALUES
('Orang Tua Contoh','user',1,'081234567890');
