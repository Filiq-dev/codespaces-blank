<?php
// app/Models/UserModel.php
namespace App\Models;

use App\Database;

class UserModel {
    private $db;

    public function __construct($config) {
        $this->db = new Database($config);
    }

    public function register($email, $password, $securityQuestion, $securityAnswer, $pin) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $securityAnswerHash = password_hash(strtolower(trim($securityAnswer)), PASSWORD_DEFAULT);
        $pinHash = password_hash($pin, PASSWORD_DEFAULT);

        try {
            $stmt = $this->db->query("INSERT INTO users (email, password_hash, security_question, security_answer, pin) VALUES (?, ?, ?, ?, ?)", 
                [$email, $passwordHash, $securityQuestion, $securityAnswerHash, $pinHash]);
            return $stmt->rowCount() > 0;
        } catch (\PDOException $e) {
            return false; // Email already exists
        }
    }

    public function login($email, $password) {
        $stmt = $this->db->query("SELECT * FROM users WHERE email = ?", [$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash'], $user['security_answer'], $user['pin']);
            return $user;
        }
        return false;
    }

    public function verifySecurityQuestion($email) {
        $stmt = $this->db->query("SELECT security_question FROM users WHERE email = ?", [$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user) {
            return $user['security_question'];
        }
        return false;
    }

    public function resetPassword($email, $answer, $newPassword) {
        $stmt = $this->db->query("SELECT * FROM users WHERE email = ?", [$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user && password_verify(strtolower(trim($answer)), $user['security_answer'])) {
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $this->db->query("UPDATE users SET password_hash = ? WHERE email = ?", [$newHash, $email]);
            return $stmt->rowCount() > 0;
        }
        return false;
    }

    public function verifyPin($email, $pin) {
        $stmt = $this->db->query("SELECT pin FROM users WHERE email = ?", [$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user && password_verify($pin, $user['pin'])) {
            return true;
        }
        return false;
    }
}
