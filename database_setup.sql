-- Create Database
CREATE DATABASE IF NOT EXISTS seenstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE seenstore;

-- Create Users Table (Fixed naming consistency)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create alias for backward compatibility
CREATE OR REPLACE VIEW user AS SELECT * FROM users;

-- Create Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Sample Products
INSERT INTO products (name, description, price, image, category) VALUES
('Smart Watch', 'Advanced smartwatch with fitness tracking and notifications', 299.99, 'assets/Smart Watch.jpg', 'electronics'),
('Wireless Headphones', 'Premium noise-cancelling wireless headphones', 199.99, 'assets/Wireless Headphones.jpg', 'electronics'),
('4K Camera', 'Professional 4K video camera with advanced features', 899.99, 'assets/4K Camera.jpg', 'electronics'),
('Designer Sunglasses', 'Stylish designer sunglasses with UV protection', 149.99, 'assets/Designer Sunglasses.jpg', 'fashion'),
('Leather Jacket', 'Premium leather jacket with modern design', 399.99, 'assets/Leather Jacket.jpg', 'fashion'),
('Sports Shoes', 'High-performance sports shoes for running', 129.99, 'assets/Sports Shoes.jpg', 'fashion'),
('Robot Vacuum', 'Smart robot vacuum cleaner with app control', 349.99, 'assets/Robot Vacuum.jpg', 'home'),
('Air Fryer', 'Digital air fryer for healthy cooking', 179.99, 'assets/Air Fryer.jpg', 'home'),
('Blender', 'Professional blender for smoothies and more', 89.99, 'assets/Blender.jpg', 'home'),
('Dumbbell Set', 'Adjustable dumbbell set for home workouts', 249.99, 'assets/Dumbbell Set.jpg', 'sports'),
('Yoga Mat', 'Premium yoga mat with non-slip surface', 49.99, 'assets/Yoga Mat.jpg', 'sports'),
('Cycling Helmet', 'Safety-certified cycling helmet', 79.99, 'assets/Cycling Helmet.jpg', 'sports');

-- Create Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_status VARCHAR(50) DEFAULT 'pending',
    order_status VARCHAR(50) DEFAULT 'processing',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Shopping Cart Table (for persistent cart storage)
CREATE TABLE IF NOT EXISTS cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create User (if needed)
-- Note: You may need to create the user in MySQL separately
-- CREATE USER IF NOT EXISTS 'app_user'@'localhost' IDENTIFIED BY '123456';
-- GRANT ALL PRIVILEGES ON seenstore.* TO 'app_user'@'localhost';
-- FLUSH PRIVILEGES;




