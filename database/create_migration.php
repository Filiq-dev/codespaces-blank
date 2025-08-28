<?php
/**
 * Migration Template Creator
 * 
 * Usage: php create_migration.php "migration_description"
 * Example: php create_migration.php "add_user_roles_table"
 */

if ($argc < 2) {
    echo "Usage: php create_migration.php \"migration_description\"\n";
    echo "Example: php create_migration.php \"add_user_roles_table\"\n";
    exit(1);
}

$description = $argv[1];
$timestamp = date('Y_m_d_H_i_s');
$filename = sprintf('%03d_%s.php', getNextMigrationNumber(), str_replace(' ', '_', $description));
$migrationPath = __DIR__ . '/migrations/' . $filename;

$migrationContent = <<<PHP
<?php
/**
 * Migration: {$filename}
 * {$description}
 */

return function(\$pdo) {
    // Your migration code here
    
    echo "{$description} completed\n";
};
PHP;

file_put_contents($migrationPath, $migrationContent);

echo "Created migration: {$filename}\n";
echo "Path: {$migrationPath}\n";

function getNextMigrationNumber() {
    $files = glob(__DIR__ . '/migrations/*.php');
    if (empty($files)) {
        return 1;
    }
    
    $numbers = [];
    foreach ($files as $file) {
        if (preg_match('/^(\d{3})_/', basename($file), $matches)) {
            $numbers[] = (int)$matches[1];
        }
    }
    
    return max($numbers) + 1;
}
