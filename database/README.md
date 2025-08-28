# Database Migrations

This directory contains the database migration system for the PHP marketplace application.

## Overview

The migration system allows you to:
- Track database schema changes over time
- Apply migrations in order
- Prevent duplicate migration execution
- Easily roll back changes (for development)

## Structure

```
database/
├── migrate.php              # Migration runner script
├── create_migration.php     # Helper script to create new migrations
├── README.md               # This documentation
└── migrations/             # Migration files directory
    ├── 001_create_initial_tables.php
    ├── 002_create_user_authentication.php
    ├── 003_add_user_profile_fields.php
    ├── 004_create_marketplace_tables.php
    └── 005_add_more_sample_products.php
```

## Usage

### Running Migrations

To run all pending migrations:

```bash
php database/migrate.php run
```

### Checking Migration Status

To see which migrations have been executed:

```bash
php database/migrate.php status
```

### Resetting Migrations (Development Only)

To reset all migrations (useful for development/testing):

```bash
php database/migrate.php reset
```

## Creating New Migrations

### Using the Migration Creator Script

The easiest way to create a new migration is to use the provided script:

```bash
php database/create_migration.php "add_user_roles_table"
```

This will create a new migration file with the proper naming convention and timestamp.

### Manual Creation

1. Create a new PHP file in the `database/migrations/` directory
2. Use the naming convention: `NNN_description.php` where NNN is a zero-padded number
3. The file should return a closure that accepts a PDO instance:

```php
<?php
/**
 * Migration: NNN_your_migration_description
 * Brief description of what this migration does
 */

return function($pdo) {
    // Your migration code here
    $pdo->exec("CREATE TABLE example (
        id INTEGER PRIMARY KEY,
        name TEXT NOT NULL
    )");

    echo "Created example table\n";
};
```

## Migration Best Practices

1. **Always test migrations** on a development database first
2. **Use transactions** for complex migrations that involve multiple steps
3. **Make migrations reversible** when possible
4. **Document your migrations** with clear comments
5. **Use meaningful names** for migration files

## Example Migration with Transaction

```php
return function($pdo) {
    try {
        $pdo->beginTransaction();

        // Multiple database operations
        $pdo->exec("ALTER TABLE users ADD COLUMN avatar_url TEXT");
        $pdo->exec("UPDATE users SET avatar_url = '/default-avatar.png'");

        $pdo->commit();
        echo "Added avatar support to users table\n";
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
};
```

## Current Database Schema

After running all migrations, your database will contain:

- **messages**: Basic message storage
- **migrations**: Tracks executed migrations
- **users**: User accounts with authentication and profile data
- **categories**: Product categories
- **products**: Marketplace products

## Troubleshooting

### Migration Fails
- Check the error message for details
- Ensure the database file is writable
- Verify PDO is properly configured

### Migration Already Executed
- Use `php database/migrate.php reset` to clear the migration history
- Or manually delete the migration record from the migrations table

### Permission Issues
- Ensure the web server has write access to the database file
- Check file permissions on `database.sqlite`
