-- Lost & Found Campus Portal
-- MySQL schema + sample data + views + trigger + stored procedure
-- Import this file in phpMyAdmin (XAMPP): Database -> Import.

SET sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
SET time_zone = '+00:00';

DROP DATABASE IF EXISTS lostfound_portal;
CREATE DATABASE lostfound_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lostfound_portal;

-- -----------------------
-- Tables
-- -----------------------

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  status ENUM('active','disabled') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL,
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  created_at DATETIME NOT NULL,
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB;

CREATE TABLE lost_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  item_name VARCHAR(140) NOT NULL,
  item_date DATE NOT NULL,
  location VARCHAR(140) NOT NULL,
  description TEXT NOT NULL,
  image_path VARCHAR(255) NULL,
  status ENUM('Open','Matched','Returned') NOT NULL DEFAULT 'Open',
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_lost_items_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_lost_items_category FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_lost_item_name (item_name),
  INDEX idx_lost_category (category_id),
  INDEX idx_lost_date (item_date)
) ENGINE=InnoDB;

CREATE TABLE found_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  item_name VARCHAR(140) NOT NULL,
  item_date DATE NOT NULL,
  location VARCHAR(140) NOT NULL,
  description TEXT NOT NULL,
  image_path VARCHAR(255) NULL,
  status ENUM('Open','Matched','Returned') NOT NULL DEFAULT 'Open',
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_found_items_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_found_items_category FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_found_item_name (item_name),
  INDEX idx_found_category (category_id),
  INDEX idx_found_date (item_date)
) ENGINE=InnoDB;

CREATE TABLE claims (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  item_type ENUM('lost','found') NOT NULL,
  item_id INT UNSIGNED NOT NULL,
  proof_details TEXT NOT NULL,
  status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  decided_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  decided_at DATETIME NULL,
  CONSTRAINT fk_claims_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_claims_decided_by FOREIGN KEY (decided_by) REFERENCES users(id)
    ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX idx_claims_item (item_type, item_id),
  INDEX idx_claims_status (status)
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  -- user_id NULL means "broadcast" (admin/system)
  user_id INT UNSIGNED NULL,
  message VARCHAR(255) NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX idx_notifications_user_read (user_id, is_read)
) ENGINE=InnoDB;

CREATE TABLE admin_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NOT NULL,
  action VARCHAR(40) NOT NULL,
  details VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_admin_logs_admin FOREIGN KEY (admin_id) REFERENCES users(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX idx_admin_logs_action (action)
) ENGINE=InnoDB;

-- -----------------------
-- Views (example)
-- -----------------------

CREATE OR REPLACE VIEW v_items_all AS
SELECT
  'lost' AS item_type,
  li.id AS item_id,
  li.item_name,
  li.item_date,
  li.location,
  li.status,
  li.category_id,
  c.name AS category_name,
  li.user_id,
  u.name AS reporter_name
FROM lost_items li
INNER JOIN categories c ON c.id = li.category_id
INNER JOIN users u ON u.id = li.user_id
UNION ALL
SELECT
  'found' AS item_type,
  fi.id AS item_id,
  fi.item_name,
  fi.item_date,
  fi.location,
  fi.status,
  fi.category_id,
  c.name AS category_name,
  fi.user_id,
  u.name AS reporter_name
FROM found_items fi
INNER JOIN categories c ON c.id = fi.category_id
INNER JOIN users u ON u.id = fi.user_id;

-- -----------------------
-- Triggers
-- When a claim is approved, mark the related item as Returned.
-- -----------------------

DELIMITER $$
CREATE TRIGGER trg_claims_after_update
AFTER UPDATE ON claims
FOR EACH ROW
BEGIN
  IF NEW.status = 'Approved' AND OLD.status <> 'Approved' THEN
    IF NEW.item_type = 'lost' THEN
      UPDATE lost_items SET status='Returned' WHERE id = NEW.item_id;
    ELSEIF NEW.item_type = 'found' THEN
      UPDATE found_items SET status='Returned' WHERE id = NEW.item_id;
    END IF;
  END IF;
END$$
DELIMITER ;

-- -----------------------
-- Stored procedure: monthly report (lost/found counts)
-- -----------------------

DELIMITER $$
CREATE PROCEDURE sp_monthly_lost_found_report(IN p_year INT, IN p_month INT)
BEGIN
  SELECT
    'lost' AS item_type,
    COUNT(*) AS total,
    SUM(status='Open') AS open_count,
    SUM(status='Matched') AS matched_count,
    SUM(status='Returned') AS returned_count
  FROM lost_items
  WHERE YEAR(item_date) = p_year AND MONTH(item_date) = p_month
  UNION ALL
  SELECT
    'found' AS item_type,
    COUNT(*) AS total,
    SUM(status='Open') AS open_count,
    SUM(status='Matched') AS matched_count,
    SUM(status='Returned') AS returned_count
  FROM found_items
  WHERE YEAR(item_date) = p_year AND MONTH(item_date) = p_month;
END$$
DELIMITER ;

-- -----------------------
-- Sample data
-- -----------------------

INSERT INTO categories (name, created_at) VALUES
('Electronics', NOW()),
('Documents', NOW()),
('Bags', NOW()),
('Accessories', NOW()),
('Books', NOW()),
('Clothing', NOW());

INSERT INTO notifications (user_id, message, is_read, created_at) VALUES
(NULL, 'Welcome to Lost & Found Campus Portal!', 0, NOW());
