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
$name = isset($input['name']) ? trim($input['name']) : null;
$phone = isset($input['phone']) ? trim($input['phone']) : null;
$email = isset($input['email']) ? trim($input['email']) : null;

$fields = [];
$params = [];
$types = "";

if ($name !== null) {
    $fields[] = "name = ?";
    $params[] = $name;
    $types .= "s";
}
if ($phone !== null) {
    $fields[] = "phone = ?";
    $params[] = $phone;
    $types .= "s";
}
if ($email !== null) {
    $fields[] = "email = ?";
    $params[] = $email;
    $types .= "s";
}

if (empty($fields)) {
    echo json_encode(["status" => "error", "message" => "No fields to update"]);
    exit();
}

$params[] = $user_id;
$types .= "i";

$query = "UPDATE users SET " . implode(", ", $fields) . " WHERE user_id = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    $query = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = ?";
    $stmt = $conn->prepare($query);
}

if ($stmt) {
    $stmt->bind_param($types, ...$params);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Profile updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update profile"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Database error"]);
}
?>
