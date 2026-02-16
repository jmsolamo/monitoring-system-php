CREATE DATABASE IF NOT EXISTS monitoring_system;

USE monitoring_system;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role INT NOT NULL,
    firebase_uid VARCHAR(128) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS drivers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plate_number VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    driver_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    destination_id INT NOT NULL,
    jo_number VARCHAR(50) NOT NULL,
    total_expenses DECIMAL(10,2) NOT NULL,
    actual_liters DECIMAL(10,2) NOT NULL,
    fuel_amount DECIMAL(10,2) NOT NULL,
    toll_fee DECIMAL(10,2) NOT NULL,
    pier_expenses DECIMAL(10,2) NOT NULL,
    particulars VARCHAR(255),
    repair_amount DECIMAL(10,2) NOT NULL,
    meals DECIMAL(10,2) NOT NULL,
    load_amount DECIMAL(10,2) NOT NULL,
    contingency VARCHAR(255),
    contingency_amount DECIMAL(10,2) NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (driver_id) REFERENCES drivers(id),
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id),
    FOREIGN KEY (destination_id) REFERENCES destinations(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert drivers
INSERT INTO drivers (name) VALUES 
('J.GAPASINAO'),
('O.DIAMA'),
('A.TOBIAS'),
('A.CALIBJO');

-- Insert vehicles
INSERT INTO vehicles (plate_number) VALUES 
('TZI 240'),
('TWO 384'),
('TEX 967'),
('CRV 851');

-- Insert destinations
INSERT INTO destinations (name) VALUES 
('TONG LUNG'),
('THUNDERBIRD'),
('CARDINAL PARANAQUE'),
('OKADA'),
('CLARK SMX');
