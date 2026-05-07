-- Create the Database
CREATE DATABASE IF NOT EXISTS creator_agency_db;
USE creator_agency_db;

-- Table 1: The "One" (Talent Managers)
CREATE TABLE talent_managers (
    manager_id INT PRIMARY KEY AUTO_INCREMENT,
    manager_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    specialization VARCHAR(50) -- e.g., Gaming, Lifestyle
);

-- Table 2: The "Many" (Content Creators)
CREATE TABLE creators (
    creator_id INT PRIMARY KEY AUTO_INCREMENT,
    creator_name VARCHAR(100) NOT NULL,
    platform VARCHAR(50) NOT NULL, -- TikTok, YT, etc.
    follower_count INT DEFAULT 0,
    manager_id INT,
    -- Establishing the One-to-Many Relationship
    CONSTRAINT fk_manager 
        FOREIGN KEY (manager_id) 
        REFERENCES talent_managers(manager_id)
        ON DELETE CASCADE
);