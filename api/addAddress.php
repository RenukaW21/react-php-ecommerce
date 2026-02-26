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

if (!isset($input['user_id']) || !isset($input['address']) || !isset($input['city']) || !isset($input['state']) || !isset($input['zip_code'])) {
    echo json_encode(["status" => "error", "message" => "user_id, address, city, state, zip_code are required"]);
    exit();
}

$user_id = (int)$input['user_id'];
$address = trim($input['address']);
$city = trim($input['city']);
$state = trim($input['state']);
$zip_code = trim($input['zip_code']);
$country = isset($input['country']) ? trim($input['country']) : 'India';

$stmt = $conn->prepare("INSERT INTO user_addresses (user_id, address, city, state, zip_code, country) VALUES (?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    // Fallback if table is named addresses
    $stmt = $conn->prepare("INSERT INTO addresses (user_id, address, city, state, zip_code, country) VALUES (?, ?, ?, ?, ?, ?)");
}

if ($stmt) {
    $stmt->bind_param("isssss", $user_id, $address, $city, $state, $zip_code, $country);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Address added successfully", "address_id" => $conn->insert_id]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to add address"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Database error"]);
}
?>
