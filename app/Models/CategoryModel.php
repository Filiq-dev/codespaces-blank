<?php
// app/Models/CategoryModel.php
namespace App\Models;

use App\Database;

class CategoryModel {
    private $db;

    public function __construct($config) {
        $this->db = new Database($config);
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->query("SELECT * FROM categories WHERE id = ?", [$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getTopLevel() {
        $stmt = $this->db->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY name");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getChildren($parentId) {
        $stmt = $this->db->query("SELECT * FROM categories WHERE parent_id = ? ORDER BY name", [$parentId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getCategoryTree() {
        $topLevel = $this->getTopLevel();
        $tree = [];

        foreach ($topLevel as $category) {
            $category['children'] = $this->getChildren($category['id']);
            $tree[] = $category;
        }

        return $tree;
    }

    public function hasChildren($categoryId) {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM categories WHERE parent_id = ?", [$categoryId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    public function getBreadcrumbs($categoryId) {
        $breadcrumbs = [];
        $current = $this->getById($categoryId);

        while ($current) {
            array_unshift($breadcrumbs, $current);
            $current = $current['parent_id'] ? $this->getById($current['parent_id']) : null;
        }

        return $breadcrumbs;
    }
}
