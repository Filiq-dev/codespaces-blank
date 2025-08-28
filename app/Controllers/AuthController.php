<?php
// app/Controllers/AuthController.php
namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLogin();
        } else {
            $this->render('auth/login');
        }
    }

    public function register() {
        // Check if user passed pre-registration test
        if (!isset($_SESSION['pre_register_passed']) || $_SESSION['pre_register_passed'] !== true) {
            header('Location: /pre-register');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleRegister();
        } else {
            $this->render('auth/register');
        }
    }

    public function preRegister() {
        // If already passed, redirect to register
        if (isset($_SESSION['pre_register_passed']) && $_SESSION['pre_register_passed'] === true) {
            header('Location: /register');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePreRegister();
        } else {
            $this->render('auth/pre_register');
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: /');
        exit;
    }

    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleForgotPassword();
        } else {
            $this->render('auth/forgot_password');
        }
    }

    private function handleLogin() {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $captcha = $_POST['captcha'] ?? '';
        $mathCaptcha = $_POST['math_captcha'] ?? '';

        if (empty($email) || empty($password) || empty($captcha) || empty($mathCaptcha)) {
            $this->render('auth/login', ['error' => 'All fields are required']);
            return;
        }

        // Security test: Capital of France
        if (strtolower(trim($captcha)) != 'paris') {
            $this->render('auth/login', ['error' => 'Incorrect answer to security question']);
            return;
        }

        // Additional security test: Math problem
        if ($mathCaptcha != '96') {
            $this->render('auth/login', ['error' => 'Incorrect math answer']);
            return;
        }

        $userModel = new UserModel($this->config);
        $user = $userModel->login($email, $password);

        if ($user) {
            session_start();
            $_SESSION['user'] = $user;
            header('Location: /');
            exit;
        } else {
            $this->render('auth/login', ['error' => 'Invalid email or password']);
        }
    }

    private function handleRegister() {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $securityQuestion = $_POST['security_question'] ?? '';
        $securityAnswer = $_POST['security_answer'] ?? '';
        $pin = $_POST['pin'] ?? '';
        $captcha = $_POST['captcha'] ?? '';

        $mathCaptcha = $_POST['math_captcha'] ?? '';

        if (empty($email) || empty($password) || empty($confirmPassword) || empty($securityQuestion) || empty($securityAnswer) || empty($pin) || empty($captcha) || empty($mathCaptcha)) {
            $this->render('auth/register', ['error' => 'All fields are required']);
            return;
        }

        if ($password !== $confirmPassword) {
            $this->render('auth/register', ['error' => 'Passwords do not match']);
            return;
        }

        if (strlen($password) < 8) {
            $this->render('auth/register', ['error' => 'Password must be at least 8 characters']);
            return;
        }

        // Security test: Capital of France
        if (strtolower(trim($captcha)) != 'paris') {
            $this->render('auth/register', ['error' => 'Incorrect answer to security question']);
            return;
        }

        // Additional security test: Math problem
        if ($mathCaptcha != '96') {
            $this->render('auth/register', ['error' => 'Incorrect math answer']);
            return;
        }

        $userModel = new UserModel($this->config);
        if ($userModel->register($email, $password, $securityQuestion, $securityAnswer, $pin)) {
            $this->render('auth/register', ['success' => 'Registration successful! Please login.']);
        } else {
            $this->render('auth/register', ['error' => 'Registration failed. Email may already exist.']);
        }
    }

    private function handlePreRegister() {
        $answers = [
            'q1' => $_POST['q1'] ?? '',
            'q2' => $_POST['q2'] ?? '',
            'q3' => $_POST['q3'] ?? '',
            'q4' => $_POST['q4'] ?? '',
            'q5' => $_POST['q5'] ?? ''
        ];

        $correct_answers = [
            'q1' => 'paris', // What is the capital of France?
            'q2' => '7',     // How many continents are there?
            'q3' => '96',    // What is 12 × 8?
            'q4' => 'jupiter', // What is the largest planet?
            'q5' => '5'      // What is 15 ÷ 3?
        ];

        $score = 0;
        $total_questions = count($correct_answers);
        $required_score = 4; // Must get at least 4 out of 5 correct

        foreach ($correct_answers as $question => $correct_answer) {
            if (strtolower(trim($answers[$question])) === $correct_answer) {
                $score++;
            }
        }

        if ($score >= $required_score) {
            $_SESSION['pre_register_passed'] = true;
            $_SESSION['pre_register_score'] = $score;
            $this->render('auth/pre_register', ['success' => "Congratulations! You passed with a score of $score/$total_questions. You can now proceed to registration.", 'passed' => true]);
        } else {
            $this->render('auth/pre_register', ['error' => "You scored $score/$total_questions. You need at least $required_score correct answers to proceed. Please try again."]);
        }
    }

    private function handleForgotPassword() {
        $email = trim($_POST['email'] ?? '');
        $answer = $_POST['security_answer'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $pin = $_POST['pin'] ?? '';

        if (empty($email)) {
            $this->render('auth/forgot_password', ['error' => 'Email is required']);
            return;
        }

        $userModel = new UserModel($this->config);
        $question = $userModel->verifySecurityQuestion($email, $answer);

        if (!$question) {
            $this->render('auth/forgot_password', ['error' => 'Invalid email']);
            return;
        }

        // If only email is provided, show the question
        if (empty($answer) || empty($newPassword) || empty($pin)) {
            $this->render('auth/forgot_password', ['security_question' => $question, 'email' => $email]);
            return;
        }

        // All fields provided, process reset
        if (!$userModel->verifyPin($email, $pin)) {
            $this->render('auth/forgot_password', ['error' => 'Invalid PIN', 'security_question' => $question, 'email' => $email]);
            return;
        }

        if ($userModel->resetPassword($email, $answer, $newPassword)) {
            $this->render('auth/forgot_password', ['success' => 'Password reset successful! Please login with your new password.']);
        } else {
            $this->render('auth/forgot_password', ['error' => 'Password reset failed', 'security_question' => $question, 'email' => $email]);
        }
    }
}
