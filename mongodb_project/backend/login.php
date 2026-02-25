<?php
session_start();
require_once __DIR__ . '/../models/User.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // ✅ Validation
    if (empty($email) || empty($password)) {
        echo "Email and password required";
        exit;
    }

    $userModel = new User();
    $user = $userModel->findByEmail($email);

    // ✅ Check user exists
    if (!$user) {
        echo "Invalid email or password";
        exit;
    }

    // ✅ Verify password
    if (!password_verify($password, $user['password'])) {
        echo "Invalid email or password";
        exit;
    }

    // ✅ Login success → create session
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['name'];

    echo "Login successful";
}
?>