-- Home Maintenance Tracker Database Schema

CREATE DATABASE IF NOT EXISTS home_maintenance_tracker
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE home_maintenance_tracker;

-- Users
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Categories shared by all users
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
);

-- Maintenance Tasks
CREATE TABLE maintenance_tasks (
    task_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    task_name VARCHAR(150) NOT NULL,
    description TEXT,
    due_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    is_recurring BOOLEAN NOT NULL DEFAULT FALSE,
    recurrence_interval INT DEFAULT NULL,
    recurrence_unit VARCHAR(20) DEFAULT NULL,
    is_archived BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id),

    FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
);

-- Maintenance History
CREATE TABLE maintenance_history (
    history_id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    completed_date DATE NOT NULL,
    cost DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT,

    FOREIGN KEY (task_id)
        REFERENCES maintenance_tasks(task_id)
);

-- Shared maintenance categories
INSERT INTO categories (category_name) VALUES
('HVAC'),
('Plumbing'),
('Electrical'),
('Appliances'),
('Exterior'),
('Interior'),
('Safety'),
('Other');

-- Login rate limiting
CREATE TABLE IF NOT EXISTS login_limits (
    limit_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
    failures INT UNSIGNED NOT NULL DEFAULT 0,
    window_start BIGINT UNSIGNED NOT NULL,
    INDEX idx_login_limits_window (window_start)
) ENGINE=InnoDB;
