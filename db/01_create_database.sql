-- Lab Equipment Management System (LEMS)
-- Database Creation Script
-- Execute this first to create the database

CREATE DATABASE IF NOT EXISTS lems_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lems_db;

-- Success message
SELECT 'Database lems_db created successfully!' AS Message;
