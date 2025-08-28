<?php
/**
 * Migration: 002_create_user_authentication
 * Create user authentication tables and sample user
 */

return function($pdo) {
    // Create users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        security_question TEXT NOT NULL,
        security_answer TEXT NOT NULL,
        pin TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Insert sample user (for testing)
    $passwordHash = password_hash('password123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT OR IGNORE INTO users (email, password_hash, security_question, security_answer, pin) VALUES
        ('admin@example.com', '$passwordHash', 'What is your favorite color?', 'blue', '1234')");

    echo "Created user authentication tables and sample user\n";
};
