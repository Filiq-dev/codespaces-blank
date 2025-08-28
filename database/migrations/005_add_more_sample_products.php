<?php
/**
 * Migration: 005_add_more_sample_products
 * Add more sample products to populate the marketplace
 */

return function($pdo) {
    // Add more categories
    $pdo->exec("INSERT OR IGNORE INTO categories (name) VALUES
        ('Home & Garden'),
        ('Sports & Outdoors'),
        ('Health & Beauty')");

    // Add more sample products
    $pdo->exec("INSERT OR IGNORE INTO products (name, description, price, category_id) VALUES
        ('Wireless Headphones', 'High-quality wireless headphones with noise cancellation', 149.99, 1),
        ('Smart Watch', 'Fitness tracking smartwatch with heart rate monitor', 299.99, 1),
        ('Running Shoes', 'Comfortable running shoes for all terrains', 89.99, 6),
        ('Yoga Mat', 'Non-slip yoga mat for home workouts', 39.99, 6),
        ('Garden Hose', '50ft durable garden hose', 24.99, 4),
        ('BBQ Grill', 'Charcoal grill for outdoor cooking', 79.99, 4),
        ('Face Moisturizer', 'Hydrating face cream for daily use', 19.99, 7),
        ('Protein Powder', 'Whey protein powder for muscle building', 49.99, 7),
        ('Coffee Maker', '12-cup programmable coffee maker', 69.99, 4),
        ('Bluetooth Speaker', 'Portable wireless speaker with waterproof design', 79.99, 1)");

    echo "Added more sample products and categories\n";
};
