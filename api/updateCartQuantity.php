<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

$data = json_decode(file_get_contents("php://input"), true);

$cart_id = isset($data['cart_id']) ? intval($data['cart_id']) : 0;
$action  = isset($data['action'])  ? trim($data['action'])    : '';

if ($cart_id <= 0 || !in_array($action, ['increase', 'decrease'])) {
    echo json_encode(["status" => "error", "message" => "Invalid cart_id or action"]);
    exit();
}

// Fetch current quantity — cart PK is "id"
$stmt = $conn->prepare("SELECT quantity FROM cart WHERE id = ?");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "DB error: " . $conn->error]);
    exit();
}
$stmt->bind_param("i", $cart_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Cart item not found"]);
    exit();
}

$row      = $result->fetch_assoc();
$quantity = (int)$row['quantity'];

if ($action === 'increase') {
    $newQty = $quantity + 1;
} else {
    // Don't go below 1
    $newQty = max(1, $quantity - 1);
}

$updateStmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
if (!$updateStmt) {
    echo json_encode(["status" => "error", "message" => "DB error: " . $conn->error]);
    exit();
}
$updateStmt->bind_param("ii", $newQty, $cart_id);
$updateStmt->execute();

echo json_encode([
    "status"      => "success",
    "message"     => "Quantity updated",
    "new_quantity" => $newQty
]);
?>
