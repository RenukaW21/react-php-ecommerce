<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if (!isset($_GET['id']) || (int)$_GET['id'] <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid product ID"]);
    exit();
}

$product_id = (int)$_GET['id'];

// Fetch product details
$stmt = $conn->prepare("SELECT product_id, product_name, price, description FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Product not found"]);
    exit();
}

$product = $result->fetch_assoc();

// Fetch category_id (assuming single or taking the first one if multiple for the 'category_id' field requirement)
$catStmt = $conn->prepare("SELECT category_id FROM product_categories WHERE product_id = ? LIMIT 1");
$catStmt->bind_param("i", $product_id);
$catStmt->execute();
$catResult = $catStmt->get_result();
$category_id = null;
if ($c = $catResult->fetch_assoc()) {
    $category_id = $c['category_id'];
}

// Fetch image (taking the first one for the 'image' field requirement)
$imgStmt = $conn->prepare("SELECT image_path FROM product_images WHERE product_id = ? LIMIT 1");
$imgStmt->bind_param("i", $product_id);
$imgStmt->execute();
$imgResult = $imgStmt->get_result();
$image = null;
if ($i = $imgResult->fetch_assoc()) {
    $image = $i['image_path'];
}

// Construct response
$finalResponse = [
    "status" => "success",
    "data" => [
        "id" => $product['product_id'],
        "name" => $product['product_name'],
        "price" => $product['price'],
        "image" => $image,
        "category_id" => $category_id,
        "description" => $product['description']
    ]
];

echo json_encode($finalResponse);
?>