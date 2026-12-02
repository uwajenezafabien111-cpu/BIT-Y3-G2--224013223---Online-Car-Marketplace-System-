-- ============================================================
-- ONLINE CAR MARKETPLACE — SCHEMA
-- Database: online_car_marketplace (3NF, InnoDB, referential integrity)
-- ============================================================

CREATE DATABASE IF NOT EXISTS online_car_marketplace
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_car_marketplace;

-- Drop in reverse FK order
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS enquiries;
DROP TABLE IF EXISTS cars;
DROP TABLE IF EXISTS users;

-- ============================================================
-- USERS
-- ============================================================
CREATE TABLE users (
    user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('admin','seller','buyer') NOT NULL DEFAULT 'buyer',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- CARS
-- ============================================================
CREATE TABLE cars (
    car_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    seller_id   INT UNSIGNED NOT NULL,
    make        VARCHAR(50)  NOT NULL,
    model       VARCHAR(80)  NOT NULL,
    year        SMALLINT UNSIGNED NOT NULL,
    price       DECIMAL(12,2) NOT NULL,
    mileage     INT UNSIGNED NOT NULL,
    status      ENUM('available','sold','pending') NOT NULL DEFAULT 'available',
    image       VARCHAR(120) DEFAULT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_cars_seller
        FOREIGN KEY (seller_id) REFERENCES users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_cars_seller (seller_id),
    INDEX idx_cars_make (make),
    INDEX idx_cars_year (year),
    INDEX idx_cars_price (price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- ENQUIRIES
-- ============================================================
CREATE TABLE enquiries (
    enquiry_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    car_id       INT UNSIGNED NOT NULL,
    buyer_id     INT UNSIGNED NULL,
    buyer_name   VARCHAR(80)  NOT NULL,
    buyer_phone  VARCHAR(20)  NOT NULL,
    message      TEXT NOT NULL,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_enq_car
        FOREIGN KEY (car_id) REFERENCES cars(car_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enq_buyer
        FOREIGN KEY (buyer_id) REFERENCES users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_enq_car (car_id),
    INDEX idx_enq_buyer (buyer_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- REPORTS
-- ============================================================
CREATE TABLE reports (
    report_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    car_id      INT UNSIGNED NOT NULL,
    reported_by INT UNSIGNED NULL,
    reason      VARCHAR(500) NOT NULL,
    status      ENUM('pending','reviewed','resolved') NOT NULL DEFAULT 'pending',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rep_car
        FOREIGN KEY (car_id) REFERENCES cars(car_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_rep_user
        FOREIGN KEY (reported_by) REFERENCES users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_rep_car (car_id),
    INDEX idx_rep_user (reported_by),
    INDEX idx_rep_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;