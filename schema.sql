-- Database Schema for Merit Transparency Platform

CREATE DATABASE IF NOT EXISTS merit_transparency;
USE merit_transparency;

CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_name VARCHAR(255) NOT NULL,
    reporter_email VARCHAR(255) NOT NULL,
    job_title VARCHAR(255) NOT NULL,
    organization VARCHAR(255) NOT NULL,
    required_qualification VARCHAR(255) NOT NULL,
    candidate_qualification VARCHAR(255) NOT NULL,
    exam_passed TINYINT(1) NOT NULL DEFAULT 0, -- 1 for Yes, 0 for No
    result_status VARCHAR(50) NOT NULL, -- e.g., 'Rejected', 'Pending', 'Hired'
    sector VARCHAR(50) NOT NULL, -- e.g., 'Government', 'Private', 'NGO'
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Index for faster querying of statistics
CREATE INDEX idx_sector ON reports(sector);
CREATE INDEX idx_result_status ON reports(result_status);

-- Sample Data (INSERT INTO)
INSERT INTO reports (reporter_name, reporter_email, job_title, organization, required_qualification, candidate_qualification, exam_passed, result_status, sector) VALUES 
('John Doe', 'john@example.com', 'Senior Accountant', 'Ministry of Finance', 'Bachelors Degree', 'Masters Degree + CPA', 1, 'Rejected', 'Government'),
('Jane Smith', 'jane@test.com', 'IT Specialist', 'Tech Corp', 'Bachelors in CS', 'Self-taught', 1, 'Hired', 'Private'),
('Ali Khan', 'ali@demo.org', 'Project Manager', 'Hope NGO', '5 years experience', '2 years experience', 0, 'Pending', 'NGO'),
('Sara Lee', 'sara@mail.net', 'Administrative Assistant', 'Local Council', 'High School Diploma', 'Bachelors Degree', 1, 'Unfairly Disqualified', 'Government'),
('Mike Ross', 'mike@law.com', 'Data Analyst', 'Retail Giant', 'Statistics Degree', 'Mathematics Degree', 1, 'Rejected', 'Private');

-- Candidates Table for Auth & Hired Status
CREATE TABLE IF NOT EXISTS candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    father_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    status VARCHAR(50) DEFAULT 'Unemployed', -- 'Unemployed', 'Hired'
    hired_job_title VARCHAR(255),
    hired_organization VARCHAR(255),
    hired_sector VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

