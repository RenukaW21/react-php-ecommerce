<?php
session_start();
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Get input data (support JSON and Form Data)
$input = json_decode(file_get_contents("php://input"), true);
if (!$input) {
    $input = $_POST;
}

if (!isset($input['user_id']) || !isset($input['product_id']) || !isset($input['quantity'])) {
    echo json_encode(["status" => "error", "message" => "user_id, product_id, and quantity are required"]);
    exit();
}

$user_id = intval($input['user_id']);
$product_id = intval($input['product_id']);
$quantity = intval($input['quantity']);

if ($quantity <= 0) {
    echo json_encode(["status" => "error", "message" => "Quantity must be greater than zero"]);
    exit();
}

// Check if product already exists in cart for this user
$check_stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
$check_stmt->bind_param("ii", $user_id, $product_id);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    // Product exists, update quantity
    $row = $result->fetch_assoc();
    $new_quantity = $row['quantity'] + $quantity;
    
    $update_stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
    $update_stmt->bind_param("iii", $new_quantity, $user_id, $product_id);
    
    if ($update_stmt->execute()) {
        echo json_encode([
            "status" => "success", 
            "message" => "Cart updated successfully",
            "data" => [
                "user_id" => $user_id,
                "product_id" => $product_id,
                "quantity" => $new_quantity
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update cart"]);
    }
} else {
    // Product does not exist, insert new record
    $insert_stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $insert_stmt->bind_param("iii", $user_id, $product_id, $quantity);
    
    if ($insert_stmt->execute()) {
        echo json_encode([
            "status" => "success", 
            "message" => "Product added to cart",
            "data" => [
                "user_id" => $user_id,
                "product_id" => $product_id,
                "quantity" => $quantity
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to add product to cart"]);
    }
}
?>
