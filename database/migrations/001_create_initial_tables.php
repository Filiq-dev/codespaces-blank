<?php
/**
 * Migration: 001_create_initial_tables
 * Create the initial database structure
 */

return function($pdo) {
    // Create messages table (from init_db.php)
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY,
        message TEXT
    )");

    // Insert welcome message
    $pdo->exec("INSERT OR IGNORE INTO messages (id, message) VALUES (1, 'Welcome to Fast PHP Website with DB!')");

    echo "Created initial tables and sample data\n";
};
