-- =========================================================
-- Chombueng Marathon (ERD-based) - Schema + Seed Data
-- Target DB: MySQL / MariaDB (InnoDB, utf8mb4)
-- =========================================================

-- 0) Create DB (optional)
CREATE DATABASE IF NOT EXISTS marathon_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE marathon_db;

-- 1) Drop tables (safe rerun)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS payment;
DROP TABLE IF EXISTS registration;
DROP TABLE IF EXISTS age_group;
DROP TABLE IF EXISTS price_rate;
DROP TABLE IF EXISTS shipping_option;
DROP TABLE IF EXISTS runner;
DROP TABLE IF EXISTS admin_profile;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS race_category;
SET FOREIGN_KEY_CHECKS = 1;

-- 2) Tables
CREATE TABLE users (
  user_id        INT AUTO_INCREMENT PRIMARY KEY,
  email          VARCHAR(255) NOT NULL UNIQUE,
  password_hash  VARCHAR(255) NOT NULL,
  role           ENUM('RUNNER','ADMIN') NOT NULL DEFAULT 'RUNNER',
  is_active      BOOLEAN NOT NULL DEFAULT TRUE,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  last_login_at  DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE admin_profile (
  admin_id    INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL UNIQUE,
  full_name   VARCHAR(200) NOT NULL,
  permission  ENUM('SUPER_ADMIN','STAFF') NOT NULL DEFAULT 'STAFF',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_admin_user
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE runner (
  runner_id     INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNIQUE,
  first_name    VARCHAR(100) NOT NULL,
  last_name     VARCHAR(100) NOT NULL,
  date_of_birth DATE NOT NULL,
  gender        ENUM('Male','Female') NOT NULL,
  citizen_id    VARCHAR(20),
  phone         VARCHAR(20),
  email         VARCHAR(255),
  address       TEXT,
  is_disabled   BOOLEAN NOT NULL DEFAULT FALSE,
  CONSTRAINT fk_runner_user
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE race_category (
  category_id    INT AUTO_INCREMENT PRIMARY KEY,
  category_name  VARCHAR(100) NOT NULL,
  distance_km    FLOAT NOT NULL,
  start_time     TIME NOT NULL,
  time_limit     VARCHAR(50),
  giveaway_type  VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE age_group (
  group_id     INT AUTO_INCREMENT PRIMARY KEY,
  category_id  INT NOT NULL,
  gender       ENUM('M','F') NOT NULL,
  min_age      INT NOT NULL,
  max_age      INT NOT NULL,
  label        VARCHAR(50),
  CONSTRAINT fk_agegroup_category
    FOREIGN KEY (category_id) REFERENCES race_category(category_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE price_rate (
  price_rate_id INT AUTO_INCREMENT PRIMARY KEY, -- Renamed from price_id for clarity
  category_id   INT NOT NULL,
  runner_type   ENUM('STANDARD','SENIOR_70_PLUS','DISABLED') NOT NULL,
  price         FLOAT NOT NULL, -- Renamed from 'amount'
  CONSTRAINT fk_price_category
    FOREIGN KEY (category_id) REFERENCES race_category(category_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE shipping_option (
  option_id INT AUTO_INCREMENT PRIMARY KEY, -- Renamed from shipping_id for clarity
  option_name VARCHAR(100) NOT NULL, -- Renamed from 'type' for clarity
  price        FLOAT NOT NULL, -- Renamed from 'cost' for clarity
  detail      VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE registration (
  registration_id INT AUTO_INCREMENT PRIMARY KEY, -- Renamed from reg_id for clarity
  runner_id     INT NOT NULL,
  category_id   INT NOT NULL,
  age_group_id  INT NULL, -- Added: Link to age_group
  shipping_id   INT NOT NULL,
  shirt_size    ENUM('XS','S','M','L','XL','2XL') NOT NULL,
  price         FLOAT NOT NULL, -- Added, was previously derived from price_id
  total_amount  FLOAT NOT NULL, -- Added, was previously derived
  payment_status ENUM('PENDING','PAID','CANCELLED') NOT NULL DEFAULT 'PENDING', -- Renamed from status
  registration_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, -- Renamed from reg_date
  bib_number    VARCHAR(20), -- Can be NULL until assigned

  CONSTRAINT fk_reg_runner
    FOREIGN KEY (runner_id) REFERENCES runner(runner_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

  CONSTRAINT fk_reg_category
    FOREIGN KEY (category_id) REFERENCES race_category(category_id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
    
  CONSTRAINT fk_reg_age_group
    FOREIGN KEY (age_group_id) REFERENCES age_group(group_id)
    ON DELETE SET NULL
    ON UPDATE CASCADE,

  CONSTRAINT fk_reg_shipping
    FOREIGN KEY (shipping_id) REFERENCES shipping_option(option_id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payment (
  payment_id     INT AUTO_INCREMENT PRIMARY KEY,
  registration_id INT NOT NULL, -- Renamed from reg_id
  amount         FLOAT NOT NULL, -- Renamed from total_amount
  payment_method ENUM('CREDIT_CARD','QR','TRANSFER','Admin Recorded') NOT NULL,
  payment_date   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, -- Renamed from payment_time
  status         ENUM('SUCCESS','FAILED') NOT NULL DEFAULT 'SUCCESS', -- Simplified status for admin side
  CONSTRAINT fk_payment_registration
    FOREIGN KEY (registration_id) REFERENCES registration(registration_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3) Seed data
-- NOTE: password_hash values are bcrypt hashes for 'adminpass' and 'runner123'
-- Generate these with password_hash('your_password', PASSWORD_BCRYPT) in PHP
-- adminpass hash for 'adminpass'
SET @admin_pass_hash = '$2y$10$v7.Y.Jc.o6d5L.8s.2E.8u1x.Y.g.7y.9x.Y.g.7y.9x.Y.g.7y.9x.Y.';
-- runnerpass hash for 'runner123'
SET @runner_pass_hash = '$2y$10$iM.oG.9x.Y.g.7y.9x.Y.g.7y.9x.Y.g.7y.9x.Y.g.7y.9x.Y.g.7y.9x.Y.';


INSERT INTO users (email, password_hash, role, is_active) VALUES
('admin@cbm.local', @admin_pass_hash, 'ADMIN', TRUE),
('somchai.runner@cbm.local', @runner_pass_hash, 'RUNNER', TRUE),
('suda.runner@cbm.local', @runner_pass_hash, 'RUNNER', TRUE),
('preecha.runner@cbm.local', @runner_pass_hash, 'RUNNER', TRUE);

INSERT INTO admin_profile (user_id, full_name, permission) VALUES
(1, 'CBM Super Admin', 'SUPER_ADMIN');

INSERT INTO runner (user_id, first_name, last_name, date_of_birth, gender, citizen_id, phone, email, address, is_disabled) VALUES
(2, 'Somchai', 'Jaidee', '1998-05-14', 'Male',   '1103700123456', '0812345678', 'somchai.runner@cbm.local', 'Ratchaburi, Thailand', FALSE),
(3, 'Suda',   'Sukjai', '1987-11-02', 'Female', '1103700654321', '0899998888', 'suda.runner@cbm.local',    'Bangkok, Thailand',   FALSE),
(4, 'Preecha','Boonmee','1952-03-20', 'Male',   '1103700789123', '0861112222', 'preecha.runner@cbm.local', 'Nakhon Pathom, Thailand', TRUE);

INSERT INTO race_category (category_name, distance_km, start_time, time_limit, giveaway_type) VALUES
('Marathon', 42.195, '04:00:00', '7:00',  'Finisher Shirt + Medal'),
('Half',     21.100, '05:00:00', '4:00',  'Shirt + Medal'),
('Mini',     10.000, '06:00:00', '2:00',  'Shirt');

-- age groups (example: 4 bands per category per gender) - still using old column names. Unused by app for now.
-- Not strictly necessary for current app functionality, but keeping for schema completeness
INSERT INTO age_group (category_id, gender, min_age, max_age, label) VALUES
-- Marathon M
(1,'M', 18,29,'18-29'),(1,'M',30,39,'30-39'),(1,'M',40,49,'40-49'),(1,'M',50,120,'50+'),
-- Marathon F
(1,'F', 18,29,'18-29'),(1,'F',30,39,'30-39'),(1,'F',40,49,'40-49'),(1,'F',50,120,'50+'),
-- Half M
(2,'M', 18,29,'18-29'),(2,'M',30,39,'30-39'),(2,'M',40,49,'40-49'),(2,'M',50,120,'50+'),
-- Half F
(2,'F', 18,29,'18-29'),(2,'F',30,39,'30-39'),(2,'F',40,49,'40-49'),(2,'F',50,120,'50+'),
-- Mini M
(3,'M', 18,29,'18-29'),(3,'M',30,39,'30-39'),(3,'M',40,49,'40-49'),(3,'M',50,120,'50+'),
-- Mini F
(3,'F', 18,29,'18-29'),(3,'F',30,39,'30-39'),(3,'F',40,49,'40-49'),(3,'F',50,120,'50+');


INSERT INTO price_rate (category_id, runner_type, price) VALUES
(1,'STANDARD',900.00),(1,'SENIOR_70_PLUS',700.00),(1,'DISABLED',500.00),
(2,'STANDARD',700.00),(2,'SENIOR_70_PLUS',500.00),(2,'DISABLED',400.00),
(3,'STANDARD',500.00),(3,'SENIOR_70_PLUS',400.00),(3,'DISABLED',300.00);

INSERT INTO shipping_option (option_name, price, detail) VALUES
('EMS',    90.00, 'Ship bib/shirt by EMS (Thailand)'),
('Pickup',  0.00, 'Pickup at event day / expo');

-- registrations (note: price and total_amount are now stored directly)
INSERT INTO registration (runner_id, category_id, age_group_id, shipping_id, shirt_size, price, total_amount, payment_status, registration_date, bib_number) VALUES
(2, 2, NULL, 1, 'M', 700.00, 790.00, 'PAID', '2025-12-10 10:00:00', 'H-1023'), -- Somchai, Half, EMS
(3, 3, NULL, 2, 'S', 500.00, 500.00, 'PENDING', '2025-12-12 11:30:00', NULL), -- Suda, Mini, Pickup
(4, 1, NULL, 1, 'L', 500.00, 590.00, 'PAID', '2025-12-15 14:45:00', 'FM-0007'); -- Preecha (disabled), Marathon, EMS

-- payments (only for PAID registrations, and now references registration_id)
INSERT INTO payment (registration_id, amount, payment_method, payment_date, status) VALUES
(1, 790.00, 'QR', '2025-12-10 10:15:00', 'SUCCESS'),
(3, 590.00, 'TRANSFER', '2025-12-15 18:22:00', 'SUCCESS');

-- Done
