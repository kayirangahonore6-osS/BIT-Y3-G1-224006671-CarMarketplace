-- Online Car Marketplace System | schema (MySQL 8 / MariaDB 10.4+) | 3NF
CREATE DATABASE IF NOT EXISTS car_marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE car_marketplace;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS reports, enquiries, cars, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  email         VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','seller','buyer') NOT NULL DEFAULT 'buyer',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE cars (
  car_id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  seller_id   INT UNSIGNED NOT NULL,
  make        VARCHAR(50)  NOT NULL,
  model       VARCHAR(50)  NOT NULL,
  year        SMALLINT UNSIGNED NOT NULL,
  price       DECIMAL(12,2) NOT NULL,
  mileage     INT UNSIGNED NOT NULL DEFAULT 0,
  status      ENUM('available','sold','hidden') NOT NULL DEFAULT 'available',
  description TEXT NULL,
  image       VARCHAR(255) NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (car_id),
  KEY idx_cars_seller (seller_id),
  KEY idx_cars_search (status, make, price),
  CONSTRAINT fk_cars_seller FOREIGN KEY (seller_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enquiries (
  enquiry_id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  car_id      INT UNSIGNED NOT NULL,
  buyer_name  VARCHAR(100) NOT NULL,
  buyer_phone VARCHAR(20)  NOT NULL,
  message     TEXT NOT NULL,
  status      ENUM('new','handled') NOT NULL DEFAULT 'new',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (enquiry_id),
  KEY idx_enq_car (car_id),
  CONSTRAINT fk_enq_car FOREIGN KEY (car_id) REFERENCES cars(car_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reports (
  report_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  car_id      INT UNSIGNED NOT NULL,
  reported_by INT UNSIGNED NOT NULL,
  reason      VARCHAR(500) NOT NULL,
  status      ENUM('open','reviewed','dismissed') NOT NULL DEFAULT 'open',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (report_id),
  UNIQUE KEY uq_report_once (car_id, reported_by),
  CONSTRAINT fk_rep_car  FOREIGN KEY (car_id)      REFERENCES cars(car_id)   ON DELETE CASCADE,
  CONSTRAINT fk_rep_user FOREIGN KEY (reported_by) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;
