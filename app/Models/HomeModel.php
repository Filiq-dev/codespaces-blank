<?php
// app/Models/HomeModel.php
namespace App\Models;

use App\Database;

class HomeModel {
    private $db;

    public function __construct($config) {
        $this->db = new Database($config);
    }

    public function getData() {
        $stmt = $this->db->query("SELECT message FROM messages WHERE id = 1");
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
