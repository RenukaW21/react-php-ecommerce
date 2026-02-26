<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if (!isset($_GET['order_id'])) {
    echo json_encode(["status" => "error", "message" => "order_id is required"]);
    exit();
}

$order_id = (int)$_GET['order_id'];

// Get order details
$order_stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
if (!$order_stmt) {
    $order_stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
}
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Order not found"]);
    exit();
}
$order = $order_result->fetch_assoc();

// Get order items
$items_stmt = $conn->prepare("
    SELECT oi.*, p.product_name, p.price as current_price 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.product_id 
    WHERE oi.order_id = ?
");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();

$items = [];
while ($row = $items_result->fetch_assoc()) {
    $items[] = $row;
}

$order['items'] = $items;

echo json_encode(["status" => "success", "data" => $order]);
?>
