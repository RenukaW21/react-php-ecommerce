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

if (!isset($input['address_id']) || !isset($input['user_id'])) {
    echo json_encode(["status" => "error", "message" => "address_id and user_id are required"]);
    exit();
}

$address_id = (int)$input['address_id'];
$user_id = (int)$input['user_id'];

$stmt = $conn->prepare("DELETE FROM user_addresses WHERE id = ? AND user_id = ?");
if (!$stmt) {
    $stmt = $conn->prepare("DELETE FROM addresses WHERE id = ? AND user_id = ?");
}

if ($stmt) {
    $stmt->bind_param("ii", $address_id, $user_id);
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(["status" => "success", "message" => "Address deleted successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Address not found or unauthorized"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete address"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Database error"]);
}
?>
