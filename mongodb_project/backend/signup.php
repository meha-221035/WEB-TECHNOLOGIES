<?php
require_once __DIR__ . '/../models/User.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // ✅ Validation
    if (empty($name) || empty($email) || empty($password)) {
        echo "All fields are required";
        exit;
    }

    if (strlen($password) < 6) {
        echo "Password must be at least 6 characters";
        exit;
    }

    $userModel = new User();

    // ✅ Duplicate check
    $existingUser = $userModel->findByEmail($email);
    if ($existingUser) {
        echo "Email already registered";
        exit;
    }

    // ✅ Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Insert user
    $userModel->createUser([
        'name' => $name,
        'email' => $email,
        'password' => $hashedPassword,
        'created_at' => date('Y-m-d H:i:s')
    ]);

    echo "Signup successful";
}
?>