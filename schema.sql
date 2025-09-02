CREATE DATABASE car_marketplace;
USE car_marketplace_prime;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    email VARCHAR(100),
    role ENUM('user', 'seller', 'admin') DEFAULT 'user'
);

CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(50),
    model VARCHAR(50),
    price DECIMAL(10,2),
    transmission ENUM('manual', 'automatic'),
    year INT,
    description TEXT,
    image VARCHAR(255),
    seller_id INT,
    featured BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (seller_id) REFERENCES users(id)
);

CREATE TABLE bids (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT,
    user_id INT,
    bid_amount DECIMAL(10,2),
    bid_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE wishlists (
    user_id INT,
    car_id INT,
    PRIMARY KEY (user_id, car_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (car_id) REFERENCES cars(id)
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_id INT,
    to_id INT,
    message TEXT,
    sent_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (from_id) REFERENCES users(id),
    FOREIGN KEY (to_id) REFERENCES users(id)
);

CREATE TABLE test_drives (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT,
    user_id INT,
    drive_date DATE,
    drive_time TIME,
    FOREIGN KEY (car_id) REFERENCES cars(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT,
    user_id INT,
    review_text TEXT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    review_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    review_id INT,
    reporter_id INT,
    reason TEXT,
    FOREIGN KEY (review_id) REFERENCES reviews(id),
    FOREIGN KEY (reporter_id) REFERENCES users(id)
);

CREATE TABLE price_alerts (
    user_id INT,
    car_id INT,
    PRIMARY KEY (user_id, car_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (car_id) REFERENCES cars(id)
);

-- Sample Data for users
INSERT INTO users (username, password, email, role) VALUES 
('admin', '$2y$10$K.0zZfYfYfYfYfYfYfYfYezpYfYfYfYfYfYfYe.', 'admin@example.com', 'admin'),  -- password admin123
('seller1', '$2y$10$K.0zZfYfYfYfYfYfYfYfYezpYfYfYfYfYfYfYe.', 'seller1@example.com', 'seller'),  -- password sell123
('user1', '$2y$10$K.0zZfYfYfYfYfYfYfYfYezpYfYfYfYfYfYfYe.', 'user1@example.com', 'user');  -- password user123

-- Sample Data for cars
INSERT INTO cars (brand, model, price, transmission, year, description, image, seller_id, featured) VALUES 
('Ferrari', '458 Italia', 250000.00, 'automatic', 2015, 'Red sports car, low mileage.', 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=500', 2, TRUE),
('Lamborghini', 'Aventador', 400000.00, 'automatic', 2020, 'Orange supercar, mint condition.', 'https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?w=500', 2, FALSE),
('Ford', 'Mustang', 50000.00, 'manual', 2018, 'Classic muscle car.', 'https://images.unsplash.com/photo-1582639510494-c80b5de9f148?w=500', 2, TRUE),
('Tesla', 'Model S', 80000.00, 'automatic', 2022, 'Electric sedan, autopilot.', 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=500', 2, FALSE),
('BMW', 'M3', 70000.00, 'manual', 2019, 'Performance coupe.', 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500', 2, FALSE);

-- Sample Data for bids
INSERT INTO bids (car_id, user_id, bid_amount) VALUES 
(1, 3, 255000.00),  -- user1 bids on Ferrari 458 Italia
(1, 3, 260000.00),  -- user1 places another bid on same car
(3, 3, 52000.00),   -- user1 bids on Ford Mustang
(4, 3, 82000.00);   -- user1 bids on Tesla Model S

-- Sample Data for wishlists
INSERT INTO wishlists (user_id, car_id) VALUES 
(3, 1),  -- user1 adds Ferrari to wishlist
(3, 3),  -- user1 adds Ford Mustang to wishlist
(3, 4);  -- user1 adds Tesla Model S to wishlist

-- Sample Data for messages
INSERT INTO messages (from_id, to_id, message) VALUES 
(3, 2, 'Hi, is the Ferrari 458 Italia still available'),  -- user1 to seller1
(2, 3, 'Yes, it\'s available! Want to schedule a test drive'),  -- seller1 replies
(3, 2, 'Can you tell me more about the Mustang\'s condition');  -- user1 asks about Mustang

-- Sample Data for test_drives
INSERT INTO test_drives (car_id, user_id, drive_date, drive_time) VALUES 
(1, 3, '2025-08-25', '14:00:00'),  -- user1 books test drive for Ferrari
(3, 3, '2025-08-26', '10:00:00');  -- user1 books test drive for Mustang

-- Sample Data for reviews
INSERT INTO reviews (car_id, user_id, review_text, rating) VALUES 
(1, 3, 'Amazing car, but a bit pricey!', 4),  -- user1 reviews Ferrari
(3, 3, 'Love the Mustang\'s power!', 5),     -- user1 reviews Mustang
(4, 3, 'Tesla\'s autopilot is cool.', 4);    -- user1 reviews Tesla

-- Sample Data for reports
INSERT INTO reports (review_id, reporter_id, reason) VALUES 
(1, 3, 'Seems biased, not detailed enough'),  -- user1 reports review on Ferrari
(2, 3, 'Possibly fake review');              -- user1 reports review on Mustang

-- Sample Data for price_alerts
INSERT INTO price_alerts (user_id, car_id) VALUES 
(3, 1),  -- user1 subscribes to Ferrari price alerts
(3, 2),  -- user1 subscribes to Lamborghini price alerts
(3, 4);  -- user1 subscribes to Tesla price alerts