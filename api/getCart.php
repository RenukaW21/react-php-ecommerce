<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if (!isset($_GET['user_id'])) {
    echo json_encode([
        "status"  => "error",
        "message" => "user_id is required"
    ]);
    exit();
}

$user_id = intval($_GET['user_id']);

// JOIN cart → products → product_images to get name, price & image
// Note: cart PK is "id" (not cart_id)
$stmt = $conn->prepare("
    SELECT
        c.id          AS cart_id,
        c.user_id,
        c.product_id,
        c.quantity,
        c.added_at,
        p.product_name,
        p.price,
        (
            SELECT pi.image_path
            FROM product_images pi
            WHERE pi.product_id = c.product_id
            LIMIT 1
        ) AS image
    FROM cart c
    INNER JOIN products p ON p.product_id = c.product_id
    WHERE c.user_id = ?
    ORDER BY c.id DESC
");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "DB error: " . $conn->error]);
    exit();
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cartItems = [];
while ($row = $result->fetch_assoc()) {
    $cartItems[] = $row;
}

echo json_encode([
    "status" => "success",
    "data"   => $cartItems
]);
?>