<?php
$config = require 'config/config.php';

$pdo = new PDO('sqlite:' . $config['db_path']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY,
    message TEXT
)");

$pdo->exec("INSERT OR IGNORE INTO messages (id, message) VALUES (1, 'Welcome to Fast PHP Website with DB!')");

echo "Database initialized successfully.\n";
