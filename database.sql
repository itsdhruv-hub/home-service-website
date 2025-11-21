-- Database schema for Household Service Booking Platform

CREATE DATABASE IF NOT EXISTS household_service_booking;
USE household_service_booking;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    image VARCHAR(255)
);

-- Services table
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2),
    duration INT, -- in minutes
    image VARCHAR(255),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Workers table
CREATE TABLE workers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    category_id INT,
    status ENUM('available', 'busy') DEFAULT 'available',
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Bookings table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT,
    worker_id INT,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'assigned', 'on_the_way', 'completed', 'cancelled') DEFAULT 'pending',
    address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (service_id) REFERENCES services(id),
    FOREIGN KEY (worker_id) REFERENCES workers(id)
);

-- Reviews table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT,
    user_id INT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert sample data
INSERT INTO users (name, email, password, phone, role) VALUES
('Admin User', 'dhruv605@gmail.com', '$2y$10$vldmBid.DId5LYJsaG/hwuf1TBXvGr76gIuhJxYw2HNDa/rf3XMyi', '1234567890', 'admin'),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654321', 'user');

INSERT INTO categories (name, description, icon) VALUES
('Carpentry', 'Woodwork, furniture repair, cabinet installation', 'hammer'),
('Electrical', 'Wiring, outlets, lighting installation and repairs', 'bolt'),
('Plumbing', 'Fix leaks, install pipes, drain cleaning', 'wrench');

INSERT INTO services (category_id, name, description, price, duration) VALUES
(3, 'Leak Repair', 'Fix water leaks', 50.00, 60),
(3, 'Pipe Installation', 'Install new pipes', 100.00, 120),
(2, 'Outlet Installation', 'Install electrical outlets', 75.00, 90),
(1, 'Furniture Assembly', 'Assemble furniture', 40.00, 45),
(1, 'Cabinet Installation', 'Professional cabinet installation and repair', 150.00, 120),
(1, 'Door Repair', 'Door installation, repair, and maintenance', 80.00, 90),
(1, 'Furniture Assembly', 'Assembly and repair of furniture', 60.00, 60),
(2, 'Electrical Wiring', 'Electrical wiring and installation', 200.00, 180),
(2, 'Outlet Installation', 'Installation and repair of electrical outlets', 75.00, 60),
(2, 'Lighting Installation', 'Installation of lighting fixtures', 100.00, 90),
(3, 'Pipe Repair', 'Pipe repair and replacement', 120.00, 120),
(3, 'Leak Detection', 'Detection and repair of leaks', 90.00, 60),
(3, 'Drain Cleaning', 'Professional drain cleaning services', 70.00, 45);

INSERT INTO workers (name, email, phone, category_id) VALUES
('Tom Brown', 'tom@example.com', '3333333333', 1),
('Sarah Wilson', 'sarah@example.com', '2222222222', 2),
('Mike Johnson', 'mike@example.com', '1111111111', 3);
