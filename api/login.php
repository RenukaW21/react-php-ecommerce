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

if (!isset($input['email']) || !isset($input['password'])) {
    echo json_encode(["status" => "error", "message" => "Email and password required"]);
    exit();
}

$email = strtolower(trim($input['email']));
$password = $input['password'];

if (empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Email and password cannot be empty"]);
    exit();
}

$stmt = $conn->prepare("SELECT user_id, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    if (password_verify($password, $user['password'])) {
        // Set session variables for consistency with backend
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_id'] = $user['user_id'];

        echo json_encode([
            "status" => "success", 
            "data" => [
                "user_id" => $user['user_id'],
                "email" => $user['email']
            ],
            "message" => "Login successful"
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Wrong password"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Email not found"]);
}
?>
