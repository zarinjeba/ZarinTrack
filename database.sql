-- =============================================
-- Zarin-Track - database.sql
-- Run this in phpMyAdmin to set up the database
-- =============================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS zarin_track;

-- Step 2: Use the database
USE zarin_track;

-- Step 3: Create the tasks table
CREATE TABLE IF NOT EXISTS tasks (
    id            INT AUTO_INCREMENT PRIMARY KEY,   -- Unique ID for each task
    title         VARCHAR(255) NOT NULL,            -- Task title (required)
    description   TEXT,                             -- Optional description
    category      VARCHAR(100),                     -- e.g. Study, Work, Personal
    priority      ENUM('low', 'medium', 'high') DEFAULT 'medium', -- Priority level
    reminder_date DATETIME,                         -- Reminder date & time
    is_done       TINYINT(1) DEFAULT 0,             -- 0 = pending, 1 = done
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Auto-set creation time
);

-- Step 4: Insert some sample tasks to test
INSERT INTO tasks (title, description, category, priority, reminder_date) VALUES
('Complete PHP Assignment', 'Submit the database project before deadline', 'Study', 'high', DATE_ADD(NOW(), INTERVAL 2 DAY)),
('Buy Groceries', 'Milk, eggs, bread, and fruits', 'Personal', 'low', DATE_ADD(NOW(), INTERVAL 1 DAY)),
('Study for Exam', 'Review chapters 3-5 for the upcoming test', 'Study', 'high', DATE_ADD(NOW(), INTERVAL 3 DAY));
