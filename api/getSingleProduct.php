<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Check if 'id' parameter is set and is a valid integer
if (!isset($_GET['id']) || (int)$_GET['id'] <= 0) {
    http_response_code(400); // Bad Request
    echo json_encode(["status" => "error", "message" => "Invalid or missing product ID"]);
    exit();
}

$product_id = (int)$_GET['id'];

// Prepare statement to fetch product details
$stmt = $conn->prepare("SELECT product_id, product_name, price, description FROM products WHERE product_id = ?");
if (!$stmt) {
    http_response_code(500); // Internal Server Error
    echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
    exit();
}

$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404); // Not Found
    echo json_encode(["status" => "error", "message" => "Product not found"]);
    exit();
}

$product = $result->fetch_assoc();

// Fetch category_id (single category)
$catStmt = $conn->prepare("SELECT category_id FROM product_categories WHERE product_id = ? LIMIT 1");
$catStmt->bind_param("i", $product_id);
$catStmt->execute();
$catResult = $catStmt->get_result();
$category_id = null;
if ($c = $catResult->fetch_assoc()) {
    $category_id = $c['category_id'];
}

// Fetch image (single image)
$imgStmt = $conn->prepare("SELECT image_path FROM product_images WHERE product_id = ? LIMIT 1");
$imgStmt->bind_param("i", $product_id);
$imgStmt->execute();
$imgResult = $imgStmt->get_result();
$image = null;
if ($i = $imgResult->fetch_assoc()) {
    $image = $i['image_path'];
}

// Construct success response
$response = [
    "status" => "success",
    "data" => [
        "id" => $product['product_id'],
        "name" => $product['product_name'],
        "price" => $product['price'],
        "description" => $product['description'],
        "image" => $image,
        "category_id" => $category_id
    ]
];

echo json_encode($response);
?>
