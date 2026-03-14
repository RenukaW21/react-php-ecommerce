<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Validate product ID
if (!isset($_GET['id']) || (int)$_GET['id'] <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid or missing product ID"]);
    exit();
}

$product_id = (int)$_GET['id'];

// ─── Fetch product with image & category in one query ─────────────
$stmt = $conn->prepare("
    SELECT
        p.product_id,
        p.product_name,
        p.price,
        p.description,
        COALESCE(p.tag, '') AS tag,
        (
            SELECT pi.image_path
            FROM product_images pi
            WHERE pi.product_id = p.product_id
            LIMIT 1
        ) AS image,
        (
            SELECT c.category_name
            FROM product_categories pc
            INNER JOIN categories c ON c.category_id = pc.category_id
            WHERE pc.product_id = p.product_id
            LIMIT 1
        ) AS category_name,
        (
            SELECT pc2.category_id
            FROM product_categories pc2
            WHERE pc2.product_id = p.product_id
            LIMIT 1
        ) AS category_id
    FROM products p
    WHERE p.product_id = ?
");

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
    exit();
}

$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Product not found"]);
    exit();
}

$product = $result->fetch_assoc();

// ─── All additional images for gallery ────────────────────────────
$allImgStmt = $conn->prepare("SELECT image_path FROM product_images WHERE product_id = ? ORDER BY image_id ASC");
$allImgStmt->bind_param("i", $product_id);
$allImgStmt->execute();
$allImgResult = $allImgStmt->get_result();
$images = [];
while ($img = $allImgResult->fetch_assoc()) {
    $images[] = $img['image_path'];
}

echo json_encode([
    "status" => "success",
    "data" => [
        "id"            => (int)$product['product_id'],
        "name"          => $product['product_name'],
        "price"         => $product['price'],
        "description"   => $product['description'],
        "tag"           => $product['tag'],
        "image"         => $product['image'],
        "images"        => $images,
        "category_name" => $product['category_name'],
        "category_id"   => $product['category_id']
    ]
]);
?>
