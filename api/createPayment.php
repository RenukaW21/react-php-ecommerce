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

if (!isset($input['order_id']) || !isset($input['user_id']) || !isset($input['amount'])) {
    echo json_encode(["status" => "error", "message" => "order_id, user_id, and amount are required"]);
    exit();
}

$order_id = (int)$input['order_id'];
$user_id = (int)$input['user_id'];
$amount = (float)$input['amount'];
$payment_method = isset($input['payment_method']) ? $input['payment_method'] : 'online';
$transaction_id = isset($input['transaction_id']) ? $input['transaction_id'] : uniqid('txn_'); // Mock transaction id for success

$stmt = $conn->prepare("INSERT INTO payments (order_id, user_id, amount, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("iidss", $order_id, $user_id, $amount, $payment_method, $transaction_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Payment created", "data" => [
        "payment_id" => $conn->insert_id,
        "transaction_id" => $transaction_id
    ]]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to create payment"]);
}
?>
