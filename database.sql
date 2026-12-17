CREATE DATABASE IF NOT EXISTS car_registration_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE car_registration_db;

CREATE TABLE IF NOT EXISTS car_registrations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    application_reference VARCHAR(40) NOT NULL UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(40) NOT NULL,
    mobile_number VARCHAR(25) NOT NULL,
    email_address VARCHAR(190) NOT NULL,
    house_number VARCHAR(60) NOT NULL,
    street_name VARCHAR(150) NOT NULL,
    area_locality VARCHAR(150) NOT NULL,
    city VARCHAR(100) NOT NULL,
    district VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pin_code VARCHAR(10) NOT NULL,
    vehicle_type VARCHAR(60) NOT NULL,
    manufacturer VARCHAR(100) NOT NULL,
    vehicle_model VARCHAR(100) NOT NULL,
    manufacturing_year SMALLINT UNSIGNED NOT NULL,
    fuel_type VARCHAR(40) NOT NULL,
    vehicle_colour VARCHAR(60) NOT NULL,
    engine_number VARCHAR(100) NOT NULL,
    chassis_number VARCHAR(100) NOT NULL,
    purchase_date DATE NOT NULL,
    vehicle_price DECIMAL(12,2) NOT NULL,
    dealer_name VARCHAR(150) NOT NULL,
    insurance_company VARCHAR(150) NOT NULL,
    insurance_policy_number VARCHAR(120) NOT NULL,
    insurance_expiry_date DATE NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_car_registrations_email (email_address),
    INDEX idx_car_registrations_chassis (chassis_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
