-- Create database (run in phpMyAdmin or mysql client)
CREATE DATABASE IF NOT EXISTS learncode_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE learncode_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Enquiries table
CREATE TABLE IF NOT EXISTS enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL,
  course_id INT NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_enquiries_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO courses (title, description) VALUES
('C Language for Beginners', 'Start your programming journey with C.'),
('JavaScript in One Video', 'Modern JS essentials explained simply.'),
('Python for Absolute Beginners', 'Hands-on Python course with exercises.'),
('Web Dev Bootcamp', 'HTML, CSS, JS fundamentals for building websites.');


