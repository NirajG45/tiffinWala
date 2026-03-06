<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch($action) {
        case 'add':
            $provider_id = intval($_POST['provider_id']);
            $subscription_type = $_POST['subscription_type'];
            
            // Check if already in cart
            $check_sql = "SELECT * FROM cart WHERE user_id = $user_id AND provider_id = $provider_id";
            $result = $conn->query($check_sql);
            
            if ($result->num_rows > 0) {
                // Update quantity
                $update_sql = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $user_id AND provider_id = $provider_id";
                $conn->query($update_sql);
            } else {
                // Add new item
                $insert_sql = "INSERT INTO cart (user_id, provider_id, subscription_type) 
                               VALUES ($user_id, $provider_id, '$subscription_type')";
                $conn->query($insert_sql);
            }
            
            echo json_encode(['success' => true, 'message' => 'Added to cart']);
            break;
            
        case 'checkout':
            // Process checkout
            $cart_items = $conn->query("SELECT c.*, p.provider_name, p.price_per_day 
                                       FROM cart c 
                                       JOIN tiffin_providers p ON c.provider_id = p.id 
                                       WHERE c.user_id = $user_id");
            
            $total_amount = 0;
            $order_details = [];
            
            while($item = $cart_items->fetch_assoc()) {
                $amount = $item['price_per_day'] * $item['quantity'];
                $total_amount += $amount;
                
                // Create order
                $order_sql = "INSERT INTO orders (user_id, provider_id, subscription_type, total_amount, status) 
                             VALUES ($user_id, {$item['provider_id']}, '{$item['subscription_type']}', $amount, 'Pending')";
                $conn->query($order_sql);
            }
            
            // Clear cart after checkout
            $conn->query("DELETE FROM cart WHERE user_id = $user_id");
            
            echo json_encode([
                'success' => true,
                'message' => 'Order placed successfully!',
                'total_amount' => $total_amount
            ]);
            break;
    }
}
?>