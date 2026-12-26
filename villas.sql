-- Create Database
CREATE DATABASE IF NOT EXISTS villa_booking;
USE villa_booking;

-- Users Table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    mobile VARCHAR(15),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Villas Table
CREATE TABLE villas (
    villa_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    room_type VARCHAR(50),
    pool BOOLEAN DEFAULT 0,
    food BOOLEAN DEFAULT 0,
    view_type VARCHAR(50),
    price DECIMAL(10,2),
    image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings Table
CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    villa_id INT,
    selected_addons TEXT,
    total_price DECIMAL(10,2),
    number_of_people INT DEFAULT 1,
    status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (villa_id) REFERENCES villas(villa_id) ON DELETE CASCADE,
    INDEX (user_id),
    INDEX (villa_id)
);

-- Admins Table
CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);


-- Insert Default Admin (password is "admin123")
INSERT INTO admins (username, password) 
VALUES ('admin', 'admin123');


-- Insert 20 villas
INSERT INTO villas (name, room_type, pool, food, view_type, price, image, description) VALUES
('Ocean View Villa', 'Single', 1, 1, 'Beach', 5000, 'images/villa1.jpg', 'Luxurious villa with beach view.'),
('Mountain Retreat', 'Double', 1, 0, 'Mountain', 4500, 'images/villa2.jpg', 'Peaceful villa near the mountains.'),
('City Lights Villa', 'Single', 0, 1, 'City', 6000, 'images/villa3.jpg', 'Modern villa with skyline views.'),
('Sunset Villa', 'Double', 1, 1, 'Beach', 5500, 'images/villa4.jpg', 'Relax with beautiful sunsets.'),
('Garden Villa', 'Single', 0, 1, 'Garden', 4800, 'images/villa5.jpg', 'Surrounded by beautiful gardens.'),
('Royal Bliss Villa', 'Double', 1, 0, 'Beach', 7500, 'images/villa6.jpg', 'Experience royal living.'),
('Serenity Villa', 'Single', 1, 1, 'Beach', 5200, 'images/villa7.jpg', 'Perfect getaway for relaxation.'),
('Lagoon Villa', 'Double', 1, 0, 'Lagoon', 8000, 'images/villa8.jpg', 'Villa with private lagoon.'),
('Golden Sands Villa', 'Single', 1, 1, 'Beach', 6200, 'images/villa9.jpg', 'Villa right on the golden sands.'),
('Hillside Villa', 'Double', 0, 1, 'Mountain', 4900, 'images/villa10.jpg', 'Stunning hillside views.'),
('Palm Grove Villa', 'Single', 1, 0, 'Beach', 5100, 'images/villa11.jpg', 'Palm trees and private pool.'),
('Blue Waters Villa', 'Double', 1, 1, 'Beach', 7000, 'images/villa12.jpg', 'Crystal clear pool and beach access.'),
('Tropical Breeze Villa', 'Single', 1, 1, 'Tropical', 5300, 'images/villa13.jpg', 'Fresh air and tropical vibes.'),
('Heritage Villa', 'Double', 0, 1, 'Garden', 5800, 'images/villa14.jpg', 'Traditional style with modern comfort.'),
('Skyline Villa', 'Single', 1, 0, 'City', 6200, 'images/villa15.jpg', 'Panoramic city skyline views.'),
('Coral Reef Villa', 'Double', 1, 1, 'Beach', 6900, 'images/villa16.jpg', 'Snorkeling and beach nearby.'),
('Silver Lake Villa', 'Single', 1, 1, 'Lake', 6400, 'images/villa17.jpg', 'Serene lake beside your villa.'),
('Sunrise Villa', 'Double', 0, 1, 'Beach', 5900, 'images/villa18.jpg', 'Watch sunrise from your bedroom.'),
('Emerald Villa', 'Single', 1, 0, 'Forest', 5700, 'images/villa19.jpg', 'Beautiful interiors and forest view.'),
('Mystic Woods Villa', 'Double', 1, 1, 'Forest', 6100, 'images/villa20.jpg', 'Villa in a mystical forest.');
