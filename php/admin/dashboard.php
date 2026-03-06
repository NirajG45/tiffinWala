<?php
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.html');
    exit;
}

// Get statistics
$stats = [];

// Total orders
$result = $conn->query("SELECT COUNT(*) as total FROM orders");
$stats['total_orders'] = $result->fetch_assoc()['total'];

// Pending orders
$result = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status = 'Pending'");
$stats['pending_orders'] = $result->fetch_assoc()['total'];

// Total users
$result = $conn->query("SELECT COUNT(*) as total FROM users");
$stats['total_users'] = $result->fetch_assoc()['total'];

// Total providers
$result = $conn->query("SELECT COUNT(*) as total FROM tiffin_providers");
$stats['total_providers'] = $result->fetch_assoc()['total'];

// Recent orders
$recent_orders = $conn->query("
    SELECT o.*, u.name as user_name, p.provider_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN tiffin_providers p ON o.provider_id = p.id 
    ORDER BY o.order_date DESC 
    LIMIT 10
");
?>