<?php
// app/Database.php
namespace App;

use PDO;

class Database {
    private $pdo;

    public function __construct($config) {
        $this->pdo = new PDO('sqlite:' . $config['db_path']);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
