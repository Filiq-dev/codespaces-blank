<?php
/**
 * Database Migration Runner
 * 
 * This script runs database migrations in order and tracks their execution
 * in a migrations table to prevent duplicate runs.
 */

$config = require __DIR__ . '/../config/config.php';

class MigrationRunner
{
    private $pdo;
    private $migrationsPath;

    public function __construct($pdo, $migrationsPath)
    {
        $this->pdo = $pdo;
        $this->migrationsPath = $migrationsPath;
        $this->ensureMigrationsTable();
    }

    /**
     * Ensure the migrations table exists
     */
    private function ensureMigrationsTable()
    {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS migrations (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            migration TEXT NOT NULL UNIQUE,
            executed_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
    }

    /**
     * Get list of migration files
     */
    private function getMigrationFiles()
    {
        $files = glob($this->migrationsPath . '/*.php');
        sort($files); // Sort by filename (timestamp-based naming)
        return $files;
    }

    /**
     * Check if a migration has been executed
     */
    private function isMigrationExecuted($migrationName)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM migrations WHERE migration = ?");
        $stmt->execute([$migrationName]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Mark a migration as executed
     */
    private function markMigrationExecuted($migrationName)
    {
        $stmt = $this->pdo->prepare("INSERT INTO migrations (migration) VALUES (?)");
        $stmt->execute([$migrationName]);
    }

    /**
     * Run a single migration
     */
    private function runMigration($file)
    {
        $migrationName = basename($file, '.php');
        
        if ($this->isMigrationExecuted($migrationName)) {
            echo "✓ Migration $migrationName already executed, skipping...\n";
            return;
        }

        echo "Running migration: $migrationName...\n";
        
        try {
            // Include the migration file (it should return a closure or have an up() function)
            $migration = require $file;
            
            if (is_callable($migration)) {
                $migration($this->pdo);
            } elseif (is_object($migration) && method_exists($migration, 'up')) {
                $migration->up($this->pdo);
            } else {
                throw new Exception("Migration $migrationName must return a callable or have an up() method");
            }
            
            $this->markMigrationExecuted($migrationName);
            echo "✓ Migration $migrationName completed successfully\n";
            
        } catch (Exception $e) {
            echo "✗ Migration $migrationName failed: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Run all pending migrations
     */
    public function run()
    {
        $files = $this->getMigrationFiles();
        
        if (empty($files)) {
            echo "No migration files found in " . $this->migrationsPath . "\n";
            return;
        }

        echo "Found " . count($files) . " migration file(s)\n";
        echo "Running migrations...\n\n";
        
        foreach ($files as $file) {
            $this->runMigration($file);
        }
        
        echo "\n✓ All migrations completed successfully!\n";
    }

    /**
     * Get status of migrations
     */
    public function status()
    {
        $files = $this->getMigrationFiles();
        
        echo "Migration Status:\n";
        echo "================\n\n";
        
        foreach ($files as $file) {
            $migrationName = basename($file, '.php');
            $status = $this->isMigrationExecuted($migrationName) ? '✓ Executed' : '○ Pending';
            echo "$migrationName: $status\n";
        }
    }

    /**
     * Reset all migrations (for development/testing)
     */
    public function reset()
    {
        echo "Resetting all migrations...\n";
        $this->pdo->exec("DELETE FROM migrations");
        echo "✓ All migrations reset. You can run them again.\n";
    }
}

// CLI Interface
if ($argc < 2) {
    echo "Usage: php migrate.php <command>\n";
    echo "Commands:\n";
    echo "  run     - Run all pending migrations\n";
    echo "  status  - Show migration status\n";
    echo "  reset   - Reset all migrations (for development)\n";
    exit(1);
}

try {
    $pdo = new PDO('sqlite:' . $config['db_path']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $migrationsPath = __DIR__ . '/migrations';
    $runner = new MigrationRunner($pdo, $migrationsPath);
    
    $command = $argv[1];
    
    switch ($command) {
        case 'run':
            $runner->run();
            break;
        case 'status':
            $runner->status();
            break;
        case 'reset':
            $runner->reset();
            break;
        default:
            echo "Unknown command: $command\n";
            exit(1);
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
