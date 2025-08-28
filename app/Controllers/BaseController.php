<?php
// app/Controllers/BaseController.php
namespace App\Controllers;

class BaseController {
    protected $config;

    public function __construct($config) {
        $this->config = $config;
        session_start();
    }

    protected function render($view, $data = []) {
        $data['config'] = $this->config;
        $data['user'] = $_SESSION['user'] ?? null;

        // Set page title if not provided
        if (!isset($data['pageTitle'])) {
            $data['pageTitle'] = $this->config['app_name'];
        }

        // Always include categories for sidebar
        if (!isset($data['categories'])) {
            $categoryModel = new \App\Models\CategoryModel($this->config);
            $data['categories'] = $categoryModel->getCategoryTree();
        }

        // Include helpers
        require_once __DIR__ . '/../Views/helpers.php';

        // Render template
        renderTemplate($view, $data);
    }

    protected function requireLogin() {
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }
}
