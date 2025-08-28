<?php
// app/Controllers/DashboardController.php
namespace App\Controllers;

use App\Models\UserModel;

class DashboardController extends BaseController {
    public function index() {
        $this->requireLogin();
        $userModel = new UserModel($this->config);

        // Get user stats (placeholder for now)
        $stats = [
            'total_orders' => 0, // Will be implemented with orders system
            'total_products' => 0, // Will be implemented with product management
            'member_since' => date('F Y', strtotime($_SESSION['user']['created_at']))
        ];

        $this->render('dashboard/index', ['stats' => $stats]);
    }

    public function profile() {
        $this->requireLogin();
        $this->render('dashboard/profile');
    }

    public function editProfile() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleEditProfile();
        } else {
            $this->render('dashboard/edit_profile');
        }
    }

    private function handleEditProfile() {
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $country = trim($_POST['country'] ?? '');
        $bio = trim($_POST['bio'] ?? '');

        // Basic validation
        if (empty($firstName) || empty($lastName)) {
            $this->render('dashboard/edit_profile', ['error' => 'First name and last name are required']);
            return;
        }

        // Update user profile in database
        $userModel = new UserModel($this->config);
        // Note: We'd need to add an updateProfile method to UserModel
        // For now, we'll use direct database update

        $config = $this->config;
        $pdo = new \PDO('sqlite:' . $config['db_path']);
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("UPDATE users SET 
            first_name = ?, last_name = ?, phone = ?, address = ?, city = ?, country = ?, bio = ? 
            WHERE id = ?");
        $stmt->execute([$firstName, $lastName, $phone, $address, $city, $country, $bio, $_SESSION['user']['id']]);

        // Update session data
        $_SESSION['user']['first_name'] = $firstName;
        $_SESSION['user']['last_name'] = $lastName;
        $_SESSION['user']['phone'] = $phone;
        $_SESSION['user']['address'] = $address;
        $_SESSION['user']['city'] = $city;
        $_SESSION['user']['country'] = $country;
        $_SESSION['user']['bio'] = $bio;

        $this->render('dashboard/edit_profile', ['success' => 'Profile updated successfully!']);
    }
}
