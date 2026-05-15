-- Run this SQL in phpMyAdmin to set up the database for the Student Management App.
-- 1. First, create a database called 'student_management' (use phpMyAdmin's "New" button)
-- 2. Click into the database, go to the SQL tab, and paste/run the CREATE TABLE statement below.

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    grade DECIMAL(4, 2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional: insert a few rows to start with so the app isn't empty
INSERT INTO students (full_name, email, course, grade) VALUES
    ('Idris Shittu', 'idris@school.com', 'Backend Development', 85.50),
    ('Tayo Adeyemi', 'tayo@school.com', 'Flutter Mobile', 78.00),
    ('Amina Bello', 'amina@school.com', 'Data Science', 92.25);
