CREATE DATABASE IF NOT EXISTS smart_parking;
USE smart_parking;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    vehicle_no VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slot_number VARCHAR(40) NOT NULL UNIQUE,
    status ENUM('available', 'occupied') NOT NULL DEFAULT 'available',
    vehicle_assigned VARCHAR(30) NULL
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    slot_id INT NOT NULL,
    vehicle_no VARCHAR(30) NOT NULL,
    time TIME NOT NULL,
    date DATE NOT NULL,
    payment_status ENUM('paid', 'unpaid') NOT NULL DEFAULT 'unpaid',
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_slot FOREIGN KEY (slot_id) REFERENCES slots(id) ON DELETE CASCADE
);

INSERT INTO slots (slot_number, status, vehicle_assigned) VALUES
('A-01', 'available', NULL),
('A-02', 'available', NULL),
('A-03', 'available', NULL),
('B-01', 'occupied', 'MH12AB1234'),
('B-02', 'available', NULL)
ON DUPLICATE KEY UPDATE slot_number = VALUES(slot_number);

