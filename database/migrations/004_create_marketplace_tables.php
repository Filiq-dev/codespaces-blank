<?php
/**
 * Migration: 004_create_marketplace_tables
 * Create categories and products tables for the marketplace
 */

return function($pdo) {
    // Create categories table
    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Create products table
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT,
        price REAL NOT NULL,
        category_id INTEGER,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id)
    )");

    // Insert sample categories (only if they don't exist)
    $pdo->exec("INSERT OR IGNORE INTO categories (name) VALUES ('Electronics'), ('Clothing'), ('Books')");

    // Insert sample products (only if they don't exist)
    $pdo->exec("INSERT OR IGNORE INTO products (name, description, price, category_id) VALUES
        ('Laptop', 'High-performance laptop', 999.99, 1),
        ('T-Shirt', 'Cotton t-shirt', 19.99, 2),
        ('Programming Book', 'Learn PHP fast', 29.99, 3)");

    echo "Created marketplace tables with sample data\n";
};
