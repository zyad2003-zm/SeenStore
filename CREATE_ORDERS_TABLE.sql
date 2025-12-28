-- ========================================
-- SeenStore Orders Table Creation Script
-- ========================================

-- Create orders table
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20) NOT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `order_items` text NOT NULL,
  `order_status` varchar(50) DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample orders for testing
INSERT INTO `orders` (`order_number`, `customer_email`, `total_amount`, `payment_method`, `order_items`, `order_status`) VALUES
('SEEN-20241221-1001', 'test@seenstore.com', 299.99, 'credit-card', '[{"id":1,"name":"Wireless Headphones","price":99.99,"qty":1},{"id":2,"name":"Smart Watch","price":199.99,"qty":1}]', 'completed'),
('SEEN-20241221-1002', 'user@example.com', 149.99, 'paypal', '[{"id":3,"name":"Bluetooth Speaker","price":149.99,"qty":1}]', 'completed'),
('SEEN-20241221-1003', 'customer@seenstore.com', 79.98, 'credit-card', '[{"id":4,"name":"Phone Case","price":39.99,"qty":2}]', 'pending');

-- Show table structure
DESCRIBE `orders`;

-- Show sample data
SELECT * FROM `orders` ORDER BY `created_at` DESC;