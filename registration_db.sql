-- Create database
CREATE DATABASE IF NOT EXISTS registration_db;
USE registration_db;

-- Create table
CREATE TABLE IF NOT EXISTS registrations (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    username VARCHAR(50),
    password VARCHAR(255),
    gender VARCHAR(10),
    dob DATE,
    profile_image VARCHAR(255),
    nationality VARCHAR(50),
    bio TEXT,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    alt_phone VARCHAR(20),
    website VARCHAR(255),
    address1 VARCHAR(255),
    address2 VARCHAR(255),
    city VARCHAR(50),
    state VARCHAR(50),
    postal_code VARCHAR(20),
    security_question VARCHAR(255),
    security_answer VARCHAR(255),
    two_factor TINYINT(1),
    terms TINYINT(1),
    subscribe TINYINT(1),
    contact_method VARCHAR(20),
    color_theme VARCHAR(7),
    meeting_time TIME,
    availability_date DATETIME,
    skill_level INT(2),
    document_file VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
