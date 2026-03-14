<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

$data = json_decode(file_get_contents("php://input"), true);

$cart_id = isset($data['cart_id']) ? intval($data['cart_id']) : 0;

if ($cart_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid cart_id"]);
    exit();
}

// cart table PK is "id"
$stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "DB error: " . $conn->error]);
    exit();
}

$stmt->bind_param("i", $cart_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(["status" => "success", "message" => "Item removed from cart"]);
} else {
    echo json_encode(["status" => "error", "message" => "Item not found or already removed"]);
}
?>
