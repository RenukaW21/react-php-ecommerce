<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$response = [];

if (isset($_GET['id']) && (int)$_GET['id'] > 0) {
    // Fetch specific category
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT category_id as id, category_name FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $response[] = $row;
    } else {
        echo json_encode(["status" => "error", "message" => "Category not found"]);
        exit();
    }
} else {
    // Fetch all categories
    $result = $conn->query("SELECT category_id as id, category_name FROM categories");
    while ($row = $result->fetch_assoc()) {
        $response[] = $row;
    }
}

echo json_encode([
    "status" => "success",
    "data" => $response
]);
?>
