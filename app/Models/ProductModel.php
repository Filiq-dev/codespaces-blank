<?php
// app/Models/ProductModel.php
namespace App\Models;

use App\Database;

class ProductModel {
    private $db;

    public function __construct($config) {
        $this->db = new Database($config);
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?", [$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getFiltered($filters = []) {
        $sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
        $params = [];

        // Search filter
        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Price range filters
        if (!empty($filters['min_price'])) {
            $sql .= " AND p.price >= ?";
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND p.price <= ?";
            $params[] = $filters['max_price'];
        }

        // Sorting
        $orderBy = " ORDER BY p.created_at DESC"; // default
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc':
                    $orderBy = " ORDER BY p.price ASC";
                    break;
                case 'price_desc':
                    $orderBy = " ORDER BY p.price DESC";
                    break;
                case 'name_asc':
                    $orderBy = " ORDER BY p.name ASC";
                    break;
                case 'name_desc':
                    $orderBy = " ORDER BY p.name DESC";
                    break;
                case 'newest':
                    $orderBy = " ORDER BY p.created_at DESC";
                    break;
            }
        }

        $sql .= $orderBy;

        $stmt = $this->db->query($sql, $params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByCategory($categoryId) {
        $stmt = $this->db->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? ORDER BY p.created_at DESC", [$categoryId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
