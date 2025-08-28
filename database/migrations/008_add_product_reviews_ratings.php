<?php
/**
 * Migration: 008_add_product_reviews_ratings
 * Add product reviews and ratings functionality
 */

return function($pdo) {
    // Create product_reviews table
    $pdo->exec("CREATE TABLE IF NOT EXISTS product_reviews (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        product_id INTEGER NOT NULL,
        user_id INTEGER NOT NULL,
        rating INTEGER NOT NULL CHECK(rating >= 1 AND rating <= 5),
        review_text TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE(product_id, user_id)
    )");

    // Add average_rating and review_count columns to products table
    try {
        $pdo->exec("ALTER TABLE products ADD COLUMN average_rating REAL DEFAULT 0");
        echo "Added average_rating column to products
";
    } catch (Exception $e) {
        echo "average_rating column already exists, skipping
";
    }

    try {
        $pdo->exec("ALTER TABLE products ADD COLUMN review_count INTEGER DEFAULT 0");
        echo "Added review_count column to products
";
    } catch (Exception $e) {
        echo "review_count column already exists, skipping
";
    }

    // Insert some sample reviews
    $pdo->exec("INSERT OR IGNORE INTO product_reviews (product_id, user_id, rating, review_text) VALUES
        (1, 1, 5, 'Excellent laptop! Great performance and build quality.'),
        (2, 1, 4, 'Comfortable t-shirt, good quality material.'),
        (3, 1, 5, 'Perfect book for learning PHP quickly!'),
        (4, 1, 4, 'Great sound quality, very satisfied with this purchase.'),
        (5, 1, 5, 'Amazing smartwatch! Tracks everything I need.')");

    echo "Created product reviews system with sample data
";
};