<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$input = json_decode(file_get_contents("php://input"), true);
if (!$input) {
    $input = $_POST;
}

if (!isset($input['user_id'])) {
    echo json_encode(["status" => "error", "message" => "user_id is required"]);
    exit();
}

$user_id = (int)$input['user_id'];
$address_id = isset($input['address_id']) ? (int)$input['address_id'] : 0;
$payment_method = isset($input['payment_method']) ? $input['payment_method'] : 'cod';

// Start transaction
$conn->begin_transaction();

try {
    // Get cart items
    $cart_stmt = $conn->prepare("SELECT c.product_id, c.quantity, p.price FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = ?");
    $cart_stmt->bind_param("i", $user_id);
    $cart_stmt->execute();
    $cart_result = $cart_stmt->get_result();

    if ($cart_result->num_rows === 0) {
        throw new Exception("Cart is empty");
    }

    $total_amount = 0;
    $items = [];
    while ($row = $cart_result->fetch_assoc()) {
        $total_amount += $row['price'] * $row['quantity'];
        $items[] = $row;
    }

    // Insert order
    $order_stmt = $conn->prepare("INSERT INTO orders (user_id, address_id, total_amount, payment_method, status) VALUES (?, ?, ?, ?, 'pending')");
    $order_stmt->bind_param("iids", $user_id, $address_id, $total_amount, $payment_method);
    if (!$order_stmt->execute()) {
        throw new Exception("Failed to create order");
    }
    $order_id = $conn->insert_id;

    // Insert order items & reduce stock
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stock_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?"); 
    
    foreach ($items as $item) {
        $item_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        if (!$item_stmt->execute()) {
             throw new Exception("Failed to add order item");
        }
        
        $stock_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
        $stock_stmt->execute();
    }

    // Clear cart
    $clear_cart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $clear_cart->bind_param("i", $user_id);
    $clear_cart->execute();

    $conn->commit();

    echo json_encode(["status" => "success", "message" => "Order placed successfully", "order_id" => $order_id]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
