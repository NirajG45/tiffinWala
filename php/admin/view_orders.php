<?php
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.html');
    exit;
}

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    $conn->query($sql);
}

// Get all orders
$orders = $conn->query("
    SELECT o.*, u.name as user_name, u.phone, p.provider_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN tiffin_providers p ON o.provider_id = p.id 
    ORDER BY o.order_date DESC
");
?>