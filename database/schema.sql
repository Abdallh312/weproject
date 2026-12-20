-- ============================================================================
-- database/schema.sql
-- Pop-Up Supper Club Website (CET214 Project 1)
-- Import this file into phpMyAdmin to create the database and sample rows.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS supper_club_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE supper_club_db;

-- Single clean table for all seat reservations
CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guest_name VARCHAR(100) NOT NULL,
  guest_email VARCHAR(120) NOT NULL,
  guest_phone VARCHAR(30) NOT NULL,
  dinner_theme VARCHAR(100) NOT NULL,
  seats INT NOT NULL DEFAULT 2,
  dietary_notes VARCHAR(255) NOT NULL DEFAULT '',
  status ENUM('Pending', 'Confirmed', 'Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed sample reservations so the Admin view has realistic data on first run
INSERT INTO reservations (guest_name, guest_email, guest_phone, dinner_theme, seats, dietary_notes, status)
VALUES
  ('Nourhan El-Masry', 'nourhan@example.com', '01012345678', 'Midnight Monochrome', 2, 'No nuts', 'Confirmed'),
  ('Karim Mansour', 'karim@example.com', '01198765432', 'Mediterranean Charcoal', 4, 'One vegetarian guest', 'Pending'),
  ('Salma Tarek', 'salma@example.com', '01234567890', 'Nordic Harvest', 2, 'Gluten-free bread', 'Confirmed'),
  ('Omar Hassan', 'omar@example.com', '01511223344', 'Midnight Monochrome', 3, '', 'Pending'),
  ('Laila Adel', 'laila@example.com', '01055667788', 'Mediterranean Charcoal', 2, 'Dairy-free dessert', 'Cancelled');
