<?php
/**
 * Migration: 003_add_user_profile_fields
 * Add profile fields to the users table
 */

return function($pdo) {
    // Check if columns already exist and add them only if they don't
    $columns = ['first_name', 'last_name', 'phone', 'address', 'city', 'country', 'bio'];
    
    foreach ($columns as $column) {
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN $column TEXT");
            echo "Added column: $column\n";
        } catch (Exception $e) {
            // Column already exists, continue
            echo "Column $column already exists, skipping\n";
        }
    }

    // Update sample user with profile info (only if not already updated)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND first_name IS NOT NULL");
    $stmt->execute(['admin@example.com']);
    
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("UPDATE users SET
            first_name = 'John',
            last_name = 'Admin',
            phone = '+1234567890',
            address = '123 Main St',
            city = 'New York',
            country = 'USA',
            bio = 'Marketplace administrator and first user.'
        WHERE email = 'admin@example.com'");
        echo "Updated sample user with profile information\n";
    } else {
        echo "Sample user profile already updated, skipping\n";
    }

    echo "User profile fields migration completed\n";
};
