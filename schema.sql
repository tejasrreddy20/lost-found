CREATE DATABASE IF NOT EXISTS findback_db;
USE findback_db;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_type VARCHAR(10) NOT NULL,         -- 'Lost' or 'Found'
    item_name VARCHAR(120) NOT NULL,
    category VARCHAR(50) NOT NULL,
    item_date DATE NOT NULL,
    location VARCHAR(150) NOT NULL,
    identifying_features TEXT NOT NULL,       -- Multiple checkbox values
    description TEXT NOT NULL,
    reporter_name VARCHAR(100) NOT NULL,
    reporter_email VARCHAR(100) NOT NULL,
    reporter_phone VARCHAR(15) NOT NULL,
    image_path VARCHAR(255) NOT NULL,         -- Uploaded item photo path
    reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
