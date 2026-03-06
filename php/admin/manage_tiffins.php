<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.html');
    exit;
}

// Add new tiffin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_tiffin'])) {
    $provider_name = $conn->real_escape_string($_POST['provider_name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $food_type = $conn->real_escape_string($_POST['food_type']);
    $location = $conn->real_escape_string($_POST['location']);
    
    $sql = "INSERT INTO tiffin_providers (provider_name, description, price_per_day, food_type, location) 
            VALUES ('$provider_name', '$description', $price, '$food_type', '$location')";
    
    if ($conn->query($sql)) {
        $success = "Tiffin service added successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Delete tiffin
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_sql = "DELETE FROM tiffin_providers WHERE id = $id";
    $conn->query($delete_sql);
    header('Location: manage_tiffins.php');
    exit;
}

// Get all tiffins
$tiffins = $conn->query("SELECT * FROM tiffin_providers ORDER BY id DESC");
?>