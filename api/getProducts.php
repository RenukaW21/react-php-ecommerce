<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Pagination settings
$page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) && (int)$_GET['limit'] > 0 ? (int)$_GET['limit'] : 20;
$offset = ($page - 1) * $limit;

// Filter params
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$whereClauses = ["1=1"];
$params = [];
$types = "";

// Filter by Category
if ($category_id > 0) {
    $whereClauses[] = "p.product_id IN (SELECT product_id FROM product_categories WHERE category_id = ?)";
    $params[] = $category_id;
    $types .= "i";
}

// Search by Name
if ($search !== "") {
    $whereClauses[] = "p.product_name LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

$whereSQL = implode(" AND ", $whereClauses);

// Query with subquery for singular image
$sql = "SELECT p.product_id as id, p.product_name as name, p.price, p.description, 
        (SELECT image_path FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) as image
        FROM products p
        WHERE $whereSQL
        ORDER BY p.product_id DESC
        LIMIT ? OFFSET ?";

$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
    exit();
}

$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    // Fetch category IDs/Names for this product (optional, but useful)
    // To keep it fast, maybe just names as a string or array
    // For now, let's keep it simple as per previous view_product style
    // You can do a separate query here if needed, but avoiding N+1 is better.
    // Let's rely on the details page for full info, or add a subquery or GROUP_CONCAT if supported.
    // Let's add simple category_id fetching if feasible.
    
    // For the LIST view, often just ID, Name, Price, Image is enough.
    $products[] = $row;
}

// Get Total Count for Pagination metadata
$countSql = "SELECT COUNT(*) as total FROM products p WHERE $whereSQL";
// We need to re-bind params excluding limit/offset!
$countStmt = $conn->prepare($countSql);
// Need to splice params/types
// The params array has everything. We need to remove the last 2 elements (Limit, Offset)
$countParams = array_slice($params, 0, -2);
$countTypes = substr($types, 0, -2);

if (!empty($countParams)) {
   $countStmt->bind_param($countTypes, ...$countParams);
}
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRow = $countResult->fetch_assoc();
$total = $totalRow['total'];
$totalPages = ceil($total / $limit);

echo json_encode([
    "status" => "success",
    "data" => $products,
    "pagination" => [
        "current_page" => $page,
        "total_pages" => $totalPages,
        "total_items" => $total,
        "items_per_page" => $limit
    ]
]);
?>
