CREATE DATABASE IF NOT EXISTS womens_tailoring
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE womens_tailoring;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(60) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tailors (
    tailor_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    specialty VARCHAR(120) NOT NULL,
    PRIMARY KEY (tailor_id),
    KEY idx_tailors_name (full_name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customers (
    customer_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    bust_cm DECIMAL(5, 2) NULL,
    waist_cm DECIMAL(5, 2) NULL,
    hip_cm DECIMAL(5, 2) NULL,
    shoulder_cm DECIMAL(5, 2) NULL,
    sleeve_length_cm DECIMAL(5, 2) NULL,
    garment_length_cm DECIMAL(5, 2) NULL,
    fitting_notes TEXT NULL,
    PRIMARY KEY (customer_id),
    KEY idx_customers_name (full_name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    order_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_id INT UNSIGNED NOT NULL,
    tailor_id INT UNSIGNED NOT NULL,
    garment_type VARCHAR(120) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    due_date DATE NOT NULL,
    status ENUM('received', 'in_progress', 'ready', 'delivered', 'cancelled') NOT NULL DEFAULT 'received',
    PRIMARY KEY (order_id),
    KEY idx_orders_customer (customer_id),
    KEY idx_orders_tailor (tailor_id),
    KEY idx_orders_due_date (due_date),
    KEY idx_orders_status (status),
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers (customer_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_orders_tailor
        FOREIGN KEY (tailor_id) REFERENCES tailors (tailor_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
