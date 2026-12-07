-- Gathered Table: run in phpMyAdmin (SQL tab) or import this file
CREATE DATABASE IF NOT EXISTS gathered_table CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gathered_table;

-- Contact page
CREATE TABLE IF NOT EXISTS contact_messages (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(255) NOT NULL,
  email      VARCHAR(255) NOT NULL,
  message    TEXT         NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Share a recipe / suggest a dish page
CREATE TABLE IF NOT EXISTS recipe_submissions (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(255) NOT NULL,
  email       VARCHAR(255) NOT NULL,
  kind        ENUM('recipe','suggestion') NOT NULL,
  title       VARCHAR(255) NOT NULL,
  region      VARCHAR(100) NOT NULL,
  ingredients TEXT         NULL,
  method      TEXT         NOT NULL,
  status      ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Newsletter signup (footer band on every page)
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  email         VARCHAR(255) NOT NULL UNIQUE,
  subscribed_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- For your screenshot after testing the forms:
-- SELECT * FROM contact_messages;
-- SELECT * FROM recipe_submissions;
-- SELECT * FROM newsletter_subscribers;
