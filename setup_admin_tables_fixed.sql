-- Database setup for Admin functionality
-- Run this SQL script to create the required tables

-- First, make sure you're using the correct database
USE menu_system;

-- Create menu_items table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create tables table (renamed to restaurant_tables to avoid keyword conflict)
CREATE TABLE IF NOT EXISTS restaurant_tables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_number INT NOT NULL UNIQUE,
    capacity INT NOT NULL,
    status ENUM('available', 'occupied', 'reserved') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert some sample menu items
INSERT INTO menu_items (name, price, category, description) VALUES
('Chicken Tikka Masala', 15.99, 'Main Course', 'Tender chicken in creamy tomato sauce'),
('Butter Chicken', 16.99, 'Main Course', 'Rich and creamy butter chicken curry'),
('Biryani Rice', 12.99, 'Main Course', 'Fragrant basmati rice with spices'),
('Samosa', 3.99, 'Appetizers', 'Crispy pastry filled with spiced potatoes'),
('Chicken Wings', 8.99, 'Appetizers', 'Spicy buffalo chicken wings'),
('Caesar Salad', 9.99, 'Salads', 'Fresh romaine lettuce with caesar dressing'),
('Chocolate Cake', 6.99, 'Desserts', 'Rich chocolate cake with frosting'),
('Ice Cream', 4.99, 'Desserts', 'Vanilla ice cream with toppings'),
('Coca Cola', 2.99, 'Beverages', 'Refreshing cola drink'),
('Fresh Juice', 4.99, 'Beverages', 'Freshly squeezed orange juice');

-- Insert some sample tables
INSERT INTO restaurant_tables (table_number, capacity, status) VALUES
(1, 4, 'available'),
(2, 6, 'occupied'),
(3, 2, 'available'),
(4, 8, 'reserved'),
(5, 4, 'available'),
(6, 6, 'occupied'),
(7, 2, 'available'),
(8, 8, 'available'),
(9, 4, 'available'),
(10, 6, 'reserved');


