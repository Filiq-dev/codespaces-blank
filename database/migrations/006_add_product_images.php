<?php
/**
 * Migration: 006_add_product_images
 * Add product image support
 */

return function($pdo) {
    // Add image column to products table
    try {
        $pdo->exec("ALTER TABLE products ADD COLUMN image_url TEXT");
        echo "Added image_url column to products\n";
    } catch (Exception $e) {
        echo "image_url column already exists, skipping\n";
    }

    // Update some products with sample images
    $pdo->exec("UPDATE products SET image_url = '/images/placeholder-product.png' WHERE image_url IS NULL");

    echo "Added product image support\n";
};
