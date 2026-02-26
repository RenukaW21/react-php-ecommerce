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

if (!isset($input['transaction_id']) || !isset($input['status'])) {
    echo json_encode(["status" => "error", "message" => "transaction_id and status are required"]);
    exit();
}

$transaction_id = $input['transaction_id'];
$status = strtolower($input['status']); // e.g., 'completed', 'failed'

$stmt = $conn->prepare("UPDATE payments SET status = ? WHERE transaction_id = ?");
$stmt->bind_param("ss", $status, $transaction_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    // Optionally update order status based on payment status
    if ($status === 'completed' || $status === 'success') {
        $pay_stmt = $conn->prepare("SELECT order_id FROM payments WHERE transaction_id = ?");
        $pay_stmt->bind_param("s", $transaction_id);
        $pay_stmt->execute();
        $pay_result = $pay_stmt->get_result();
        if ($pay_result->num_rows > 0) {
            $order_id = $pay_result->fetch_assoc()['order_id'];
            $order_stmt = $conn->prepare("UPDATE orders SET status = 'processing' WHERE id = ?");
            if (!$order_stmt) {
                $order_stmt = $conn->prepare("UPDATE orders SET status = 'processing' WHERE order_id = ?");
            }
            $order_stmt->bind_param("i", $order_id);
            $order_stmt->execute();
        }
    }
    
    echo json_encode(["status" => "success", "message" => "Payment status updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update payment status"]);
}
?>
