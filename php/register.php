<?php
// register.php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirmPassword']; // ✅ FIXED
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $food     = $_POST['preferredFood'] ?? null;
    $terms    = isset($_POST['terms']);
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;

    // Validation
    if (
        empty($name) || empty($email) || empty($password) ||
        empty($confirm) || empty($phone) || empty($address)
    ) {
        $error = 'All required fields are mandatory';
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    }
    elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    }
    elseif ($password !== $confirm) {
        $error = 'Passwords do not match';
    }
    elseif (!$terms) {
        $error = 'You must accept Terms & Conditions';
    }
    else {
        // Check email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $error = 'Email already registered';
        }
        else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $pdo->prepare(
                "INSERT INTO users 
                (name, email, password, phone, address, preferred_food, newsletter, role, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'user', NOW())"
            );

            if ($stmt->execute([
                $name,
                $email,
                $hashed_password,
                $phone,
                $address,
                $food,
                $newsletter
            ])) {

                // Auto login
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $name;
                $_SESSION['role'] = 'user';

                header("Location: profile.php");
                exit;

            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
