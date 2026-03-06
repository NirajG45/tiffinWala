CREATE DATABASE IF NOT EXISTS tiffinwala;
USE tiffinwala;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    password VARCHAR(255) NOT NULL,
    preferred_food VARCHAR(20),
    newsletter BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE
);

-- Tiffin services table
CREATE TABLE tiffin_services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    provider_name VARCHAR(100),
    provider_phone VARCHAR(15),
    provider_email VARCHAR(100),
    type ENUM('Veg', 'Non-Veg', 'Jain', 'Diet') NOT NULL,
    location VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    rating DECIMAL(3,2) DEFAULT 0.00,
    review_count INT DEFAULT 0,
    delivery_time VARCHAR(50),
    experience VARCHAR(50),
    meals_served INT DEFAULT 0,
    satisfaction_rate DECIMAL(5,2),
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Menu items table
CREATE TABLE menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    is_special BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (service_id) REFERENCES tiffin_services(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    plan_type ENUM('Daily', 'Weekly', 'Monthly') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    meal_type ENUM('Lunch', 'Dinner', 'Both') DEFAULT 'Lunch',
    quantity INT DEFAULT 1,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Preparing', 'On the way', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    delivery_address TEXT NOT NULL,
    special_instructions TEXT,
    payment_status ENUM('Pending', 'Paid', 'Failed') DEFAULT 'Pending',
    payment_method VARCHAR(50),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (service_id) REFERENCES tiffin_services(id)
);

-- Cart table
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    quantity INT DEFAULT 1,
    plan_type ENUM('Daily', 'Weekly', 'Monthly') DEFAULT 'Daily',
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (service_id) REFERENCES tiffin_services(id)
);

-- Testimonials table
CREATE TABLE testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    service_id INT,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    is_approved BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (service_id) REFERENCES tiffin_services(id)
);

-- Subscribers table
CREATE TABLE subscribers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Insert sample tiffin services
INSERT INTO tiffin_services (name, description, provider_name, type, location, price, rating, review_count, delivery_time, experience, meals_served, satisfaction_rate, is_featured) VALUES
('Maa Ki Rasoi', 'Traditional home-style vegetarian meals with love and care passed down through generations.', 'Mrs. Sharma', 'Veg', 'South Delhi', 180.00, 4.8, 245, '30-40 mins', '15+ Years', 50000, 98.0, TRUE),
('Healthy Bites', 'Calorie-counted diet meals with nutrition tracking for weight management and healthy living.', 'Dietician Roy', 'Diet', 'North Delhi', 250.00, 4.9, 189, '40-50 mins', '8+ Years', 30000, 99.0, TRUE),
('Royal Non-Veg', 'Premium non-vegetarian delicacies with authentic recipes using fresh ingredients.', 'Chef Singh', 'Non-Veg', 'West Delhi', 300.00, 4.7, 312, '45-55 mins', '20+ Years', 75000, 96.0, TRUE),
('Jain Aahar', 'Authentic Jain meals prepared without onion, garlic, and root vegetables.', 'Mrs. Jain', 'Jain', 'East Delhi', 200.00, 4.8, 178, '35-45 mins', '12+ Years', 40000, 97.0, TRUE);

-- Insert sample menu items
INSERT INTO menu_items (service_id, name, description, price) VALUES
(1, 'Daily Thali', 'Complete meal with 4 dishes, rice, roti, salad', 180.00),
(1, 'Special Thali', 'Premium thali with dessert', 220.00),
(1, 'Diet Thali', 'Low-calorie healthy meal', 200.00),
(2, 'Weight Loss Meal', '500-calorie balanced meal', 250.00),
(2, 'Protein Rich Meal', 'High protein for fitness', 280.00),
(2, 'Keto Meal Plan', 'Low carb, high fat', 300.00),
(3, 'Chicken Thali', 'Chicken curry with rice and sides', 300.00),
(3, 'Mutton Special', 'Mutton curry with naan', 350.00),
(3, 'Seafood Platter', 'Fish or prawn curry', 320.00),
(4, 'Jain Thali', 'Traditional Jain meal', 200.00),
(4, 'Special Jain', 'With extra dishes', 240.00),
(4, 'Fasting Meal', 'For fasting days', 180.00);