CREATE DATABASE IF NOT EXISTS urban_furnish CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE urban_furnish;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    rating DECIMAL(2,1) NOT NULL DEFAULT 4.8,
    reviews INT NOT NULL DEFAULT 0,
    image_url VARCHAR(500) NOT NULL,
    on_sale TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO products (name, category, description, price, rating, reviews, image_url, on_sale) VALUES
('Modern Velvet Sofa', 'Living Room', 'A contemporary velvet sofa with plush cushions and sleek lines.', 1199.00, 4.8, 124, 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1000&h=750&q=80', 1),
('Scandinavian Dining Table', 'Dining Room', 'A minimalist dining table made with premium oak and modern styling.', 899.00, 4.9, 89, 'https://images.unsplash.com/photo-1615066390971-03e4e1c36ddf?auto=format&fit=crop&w=1000&h=750&q=80', 0),
('King Size Platform Bed', 'Bedroom', 'Elegant platform bed with tufted headboard and sturdy frame.', 1499.00, 4.6, 156, 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1000&h=750&q=80', 1),
('Lounge Accent Chair', 'Living Room', 'Comfortable accent chair with rich upholstery and modern support.', 499.00, 4.7, 68, 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1000&h=750&q=80', 0),
('Office Work Desk', 'Office', 'A clean and minimalist desk built for productivity and style.', 649.00, 4.5, 74, 'https://images.unsplash.com/photo-1449247709967-d4461a6a6103?auto=format&fit=crop&w=1000&h=750&q=80', 0),
('Outdoor Patio Set', 'Outdoor', 'Durable outdoor furniture set with modern design and weatherproof finish.', 1299.00, 4.7, 43, 'https://images.unsplash.com/photo-1623625434531-d130448273c1?auto=format&fit=crop&w=1000&h=750&q=80', 0),
('Bedroom Nightstand', 'Bedroom', 'A sleek nightstand with drawer storage and elegant finish.', 249.00, 4.4, 58, 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?auto=format&fit=crop&w=1000&h=750&q=80', 0),
('Contemporary Rug', 'Living Room', 'A modern area rug to complete your living room layout.', 299.00, 4.6, 92, 'https://images.unsplash.com/photo-1600166898405-da9535204843?auto=format&fit=crop&w=1000&h=750&q=80', 1);
