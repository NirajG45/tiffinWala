<?php
require_once '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.html');
    exit;
}

$user_id = $_SESSION['user_id'];

// FETCH USER DATA
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// UPDATE PROFILE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $gender     = $_POST['gender'] ?? null;
    $dob        = $_POST['dob'] ?? null;
    $diet       = $_POST['dietary_preference'];
    $allergies  = $_POST['allergies'];
    $delivery   = $_POST['preferred_delivery_time'];

    // AVATAR UPLOAD 
    $avatarPath = $user['avatar'];

    if (!empty($_FILES['avatar']['name'])) {
        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $fileName = 'avatar_' . $user_id . '.' . $ext;
        $uploadPath = '../uploads/avatars/' . $fileName;

        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadPath)) {
            $avatarPath = 'uploads/avatars/' . $fileName;
        }
    }

    //   UPDATE QUERY
    $update = $conn->prepare("
        UPDATE users SET
            first_name = ?,
            last_name = ?,
            email = ?,
            phone = ?,
            gender = ?,
            dob = ?,
            dietary_preference = ?,
            allergies = ?,
            preferred_delivery_time = ?,
            avatar = ?
        WHERE id = ?
    ");

    $update->bind_param(
        "ssssssssssi",
        $first_name,
        $last_name,
        $email,
        $phone,
        $gender,
        $dob,
        $diet,
        $allergies,
        $delivery,
        $avatarPath,
        $user_id
    );

    if ($update->execute()) {
        $_SESSION['user_name'] = $first_name;
        $success = "Profile updated successfully!";
    } else {
        $error = "Profile update failed!";
    }
}
?>
