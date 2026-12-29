CREATE DATABASE IF NOT EXISTS findback_db;
USE findback_db;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ref_id VARCHAR(24) NOT NULL UNIQUE,
    report_type ENUM('Lost', 'Found') NOT NULL,
    item_title VARCHAR(120) NOT NULL,
    category VARCHAR(60) NOT NULL,
    item_date DATE NOT NULL,
    location VARCHAR(150) NOT NULL,
    features TEXT NOT NULL,
    other_feature VARCHAR(255) DEFAULT '',
    description TEXT,
    reporter_name VARCHAR(120) NOT NULL,
    reporter_id VARCHAR(40) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    photo_path VARCHAR(255) DEFAULT '',
    photo_original_name VARCHAR(255) DEFAULT '',
    status ENUM('Open', 'Claimed', 'Resolved') NOT NULL DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
