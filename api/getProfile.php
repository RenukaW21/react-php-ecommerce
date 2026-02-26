<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if (!isset($_GET['user_id'])) {
    echo json_encode(["status" => "error", "message" => "user_id is required"]);
    exit();
}

$user_id = (int)$_GET['user_id'];

// Excluding password from SELECT
$stmt = $conn->prepare("SELECT user_id, name, email, phone FROM users WHERE user_id = ?");
if (!$stmt) {
    $stmt = $conn->prepare("SELECT id as user_id, name, email, phone FROM users WHERE id = ?");
}

if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["status" => "success", "data" => $result->fetch_assoc()]);
    } else {
        echo json_encode(["status" => "error", "message" => "User not found"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Failed to fetch profile"]);
}
?>
