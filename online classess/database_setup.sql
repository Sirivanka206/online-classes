-- Create Database
CREATE DATABASE IF NOT EXISTS online_notes_system;
USE online_notes_system;

-- Announcements Table
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    posted_by VARCHAR(100) NOT NULL,
    posted_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_date DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active',
    category VARCHAR(100) DEFAULT 'General'
);

-- Exams Table
CREATE TABLE IF NOT EXISTS exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_name VARCHAR(255) NOT NULL,
    exam_date DATE NOT NULL,
    exam_time TIME NOT NULL,
    subject VARCHAR(100) NOT NULL,
    duration_minutes INT NOT NULL,
    exam_location VARCHAR(255),
    exam_type ENUM('Midterm', 'Final', 'Quiz', 'Practical') DEFAULT 'Midterm',
    instructions LONGTEXT,
    created_by VARCHAR(100) NOT NULL,
    created_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_date DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Sample Data for Announcements
INSERT INTO announcements (title, description, posted_by, category) VALUES
('Welcome to Online Notes System', 'Welcome to our online notes sharing and class information system. Here you can find all announcements and exam schedules.', 'Admin', 'General'),
('New Class Schedule Available', 'The updated class schedule for this semester is now available. Please check the portal for more details.', 'Faculty', 'Announcements'),
('Library Resources Updated', 'New research materials and e-books have been added to the library. Access them through the portal.', 'Admin', 'Resources');

-- Sample Data for Exams
INSERT INTO exams (exam_name, exam_date, exam_time, subject, duration_minutes, exam_location, exam_type, instructions, created_by) VALUES
('Mid Semester Exam - Java Programming', '2026-07-15', '10:00:00', 'Java', 120, 'Lab-101', 'Midterm', 'Bring ID card. No external materials allowed.', 'Faculty'),
('Quiz - Data Structures', '2026-07-10', '14:00:00', 'Data Structures', 60, 'Class-A', 'Quiz', 'MCQ based. No preparation materials.', 'Faculty'),
('Final Exam - Web Development', '2026-08-20', '09:00:00', 'Web Development', 180, 'Lab-205', 'Final', 'Practical exam. Laptop required.', 'Faculty');
