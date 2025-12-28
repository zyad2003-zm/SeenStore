<?php
// Static products without database - for testing
header('Content-Type: application/json; charset=UTF-8');

// Static products data
$products = [
    [
        'id' => 1,
        'name' => 'Smart Watch',
        'description' => 'Advanced smartwatch with fitness tracking and notifications',
        'price' => 299.99,
        'image' => 'assets/Smart Watch.jpg',
        'category' => 'electronics'
    ],
    [
        'id' => 2,
        'name' => 'Wireless Headphones',
        'description' => 'Premium noise-cancelling wireless headphones',
        'price' => 199.99,
        'image' => 'assets/Wireless Headphones.jpg',
        'category' => 'electronics'
    ],
    [
        'id' => 3,
        'name' => '4K Camera',
        'description' => 'Professional 4K video camera with advanced features',
        'price' => 899.99,
        'image' => 'assets/4K Camera.jpg',
        'category' => 'electronics'
    ],
    [
        'id' => 4,
        'name' => 'Designer Sunglasses',
        'description' => 'Stylish designer sunglasses with UV protection',
        'price' => 149.99,
        'image' => 'assets/Designer Sunglasses.jpg',
        'category' => 'fashion'
    ],
    [
        'id' => 5,
        'name' => 'Leather Jacket',
        'description' => 'Premium leather jacket with modern design',
        'price' => 399.99,
        'image' => 'assets/Leather Jacket.jpg',
        'category' => 'fashion'
    ],
    [
        'id' => 6,
        'name' => 'Sports Shoes',
        'description' => 'High-performance sports shoes for running',
        'price' => 129.99,
        'image' => 'assets/Sports Shoes.jpg',
        'category' => 'fashion'
    ],
    [
        'id' => 7,
        'name' => 'Robot Vacuum',
        'description' => 'Smart robot vacuum cleaner with app control',
        'price' => 349.99,
        'image' => 'assets/Robot Vacuum.jpg',
        'category' => 'home'
    ],
    [
        'id' => 8,
        'name' => 'Air Fryer',
        'description' => 'Digital air fryer for healthy cooking',
        'price' => 179.99,
        'image' => 'assets/Air Fryer.jpg',
        'category' => 'home'
    ],
    [
        'id' => 9,
        'name' => 'Blender',
        'description' => 'Professional blender for smoothies and more',
        'price' => 89.99,
        'image' => 'assets/Blender.jpg',
        'category' => 'home'
    ],
    [
        'id' => 10,
        'name' => 'Dumbbell Set',
        'description' => 'Adjustable dumbbell set for home workouts',
        'price' => 249.99,
        'image' => 'assets/Dumbbell Set.jpg',
        'category' => 'sports'
    ],
    [
        'id' => 11,
        'name' => 'Yoga Mat',
        'description' => 'Premium yoga mat with non-slip surface',
        'price' => 49.99,
        'image' => 'assets/Yoga Mat.jpg',
        'category' => 'sports'
    ],
    [
        'id' => 12,
        'name' => 'Cycling Helmet',
        'description' => 'Safety-certified cycling helmet',
        'price' => 79.99,
        'image' => 'assets/Cycling Helmet.jpg',
        'category' => 'sports'
    ]
];

echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>