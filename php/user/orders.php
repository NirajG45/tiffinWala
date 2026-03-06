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

/* =========================
   1️⃣ USER ORDERS (SECURE)
========================= */

$stmt = $conn->prepare("
    SELECT 
        o.id,
        o.order_code,
        o.order_date,
        o.status,
        o.total_amount,
        o.delivery_address,
        o.payment_method,
        p.provider_name,
        p.image_url
    FROM orders o
    JOIN tiffin_providers p ON o.provider_id = p.id
    WHERE o.user_id = ?
    ORDER BY o.order_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$ordersResult = $stmt->get_result();

$orders = [];

while ($order = $ordersResult->fetch_assoc()) {

    /* =========================
       2️⃣ FETCH ORDER ITEMS
    ========================= */
    $itemStmt = $conn->prepare("
        SELECT item_name, food_type, quantity, price
        FROM order_items
        WHERE order_id = ?
    ");
    $itemStmt->bind_param("i", $order['id']);
    $itemStmt->execute();
    $itemsResult = $itemStmt->get_result();

    $items = [];
    while ($item = $itemsResult->fetch_assoc()) {
        $items[] = $item;
    }

    /* =========================
       3️⃣ FEATURES FLAGS
    ========================= */
    $canCancel = in_array($order['status'], ['Pending', 'Confirmed']);
    $canTrack  = in_array($order['status'], ['Out for Delivery']);
    $canReorder = in_array($order['status'], ['Delivered', 'Cancelled']);

    $orders[] = [
        'order' => $order,
        'items' => $items,
        'features' => [
            'cancel' => $canCancel,
            'track' => $canTrack,
            'reorder' => $canReorder
        ]
    ];
}

/* =========================
   4️⃣ ACTIVE SUBSCRIPTIONS
========================= */

$subStmt = $conn->prepare("
    SELECT 
        s.id,
        s.plan_name,
        s.start_date,
        s.end_date,
        s.status,
        s.delivery_time,
        p.provider_name
    FROM subscriptions s
    JOIN tiffin_providers p ON s.provider_id = p.id
    WHERE s.user_id = ? AND s.status = 'Active'
");
$subStmt->bind_param("i", $user_id);
$subStmt->execute();
$subscriptionsResult = $subStmt->get_result();

$subscriptions = [];

while ($sub = $subscriptionsResult->fetch_assoc()) {

    // Next delivery calculation
    $nextDelivery = date('Y-m-d', strtotime('+1 day'));

    $subscriptions[] = [
        'subscription' => $sub,
        'next_delivery' => $nextDelivery,
        'can_pause' => true,
        'can_cancel' => true
    ];
}
?>
