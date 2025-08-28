<?php
$config = require 'config/config.php';

$pdo = new PDO('sqlite:' . $config['db_path']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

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

// Insert sample categories
$pdo->exec("INSERT OR IGNORE INTO categories (name) VALUES ('Electronics'), ('Clothing'), ('Books')");

// Insert sample products
$pdo->exec("INSERT OR IGNORE INTO products (name, description, price, category_id) VALUES 
    ('Laptop', 'High-performance laptop', 999.99, 1),
    ('T-Shirt', 'Cotton t-shirt', 19.99, 2),
    ('Programming Book', 'Learn PHP fast', 29.99, 3)");

echo "Marketplace database schema updated successfully.\n";
