-- Home Maintenance Tracker Database Schema

-- Create the local database if it does not already exist.
-- Use UTF-8 so names and notes can contain a wide range of characters.
CREATE DATABASE IF NOT EXISTS home_maintenance_tracker
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Select the database before creating its tables.
USE home_maintenance_tracker;

-- Users
-- Each account has its own ID and a unique email address.
-- Store a password hash instead of the original password.
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC
DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories shared by all users
-- Keep one shared list of categories for all accounts.
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC
DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Maintenance Tasks
-- Store the tasks each user creates, including their schedule and status.
CREATE TABLE maintenance_tasks (
    task_id INT AUTO_INCREMENT PRIMARY KEY,
    -- Identify the account that owns this task.
    user_id INT NOT NULL,
    -- Link the task to a shared maintenance category.
    category_id INT NOT NULL,
    task_name VARCHAR(150) NOT NULL,
    description TEXT,
    due_date DATE NOT NULL,
    last_completed_date DATE DEFAULT NULL,
    -- Pending tasks still need attention; completed tasks are finished.
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    -- Recurring tasks repeat after a set number of days, weeks, months or years.
    is_recurring BOOLEAN NOT NULL DEFAULT FALSE,
    -- The interval is the number of units between scheduled due dates.
    recurrence_interval INT DEFAULT NULL,
    -- The unit tells the application how to calculate the next due date.
    recurrence_unit VARCHAR(20) DEFAULT NULL,
    -- Hide archived tasks from the active list without deleting their records.
    is_archived BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    -- Require the task owner to exist in the users table.
    FOREIGN KEY (user_id)
        REFERENCES users(user_id),

    -- Require the selected category to exist.
    FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC
DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Maintenance History
-- Record each completed maintenance event, including repeat completions.
CREATE TABLE maintenance_history (
    history_id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    completed_date DATE NOT NULL,
    -- Store the maintenance cost with two decimal places for cents.
    cost DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT,

    -- Link each history entry to its original task.
    FOREIGN KEY (task_id)
        REFERENCES maintenance_tasks(task_id)
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC
DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Shared maintenance categories
-- Add the default choices shown in the task form.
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
-- Track login failures across browser sessions to slow password guessing.
CREATE TABLE IF NOT EXISTS login_limits (
    -- Store a hashed identifier for an account or IP-based limit.
    limit_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
    -- Count failed login attempts within the current time window.
    failures INT UNSIGNED NOT NULL DEFAULT 0,
    -- Store the start of the current window as a Unix timestamp.
    window_start BIGINT UNSIGNED NOT NULL,
    -- Make it easier to find old windows during database maintenance.
    INDEX idx_login_limits_window (window_start)
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC
DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
