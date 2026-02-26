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

$stmt = $conn->prepare("SELECT * FROM user_addresses WHERE user_id = ?");
if (!$stmt) {
    $stmt = $conn->prepare("SELECT * FROM addresses WHERE user_id = ?");
}

if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $addresses = [];
    while ($row = $result->fetch_assoc()) {
        $addresses[] = $row;
    }

    echo json_encode(["status" => "success", "data" => $addresses]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error"]);
}
?>
