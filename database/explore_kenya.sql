
-- EXPLORE KENYA DATABASE
-- Tourist Destination Feedback System

CREATE DATABASE IF NOT EXISTS explore_kenya_db;

USE explore_kenya_db;

-- Create visitor feedback table

CREATE TABLE IF NOT EXISTS visitor_feedback (

    feedback_id INT AUTO_INCREMENT PRIMARY KEY,

    visitor_name VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL,

    destination VARCHAR(150) NOT NULL,

    visit_date DATE NOT NULL,

    rating INT NOT NULL,

    experience VARCHAR(50) NOT NULL,

    comments TEXT NOT NULL,

    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);