<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// ─── Pagination ────────────────────────────────────────────────────
$page   = isset($_GET['page'])  && (int)$_GET['page']  > 0 ? (int)$_GET['page']  : 1;
$limit  = isset($_GET['limit']) && (int)$_GET['limit'] > 0 ? (int)$_GET['limit'] : 20;
$offset = ($page - 1) * $limit;

// ─── Filter params ─────────────────────────────────────────────────
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$search      = isset($_GET['search'])      ? trim($_GET['search'])       : "";
$sort        = isset($_GET['sort'])        ? trim($_GET['sort'])         : "latest";

// ─── Build WHERE clauses ───────────────────────────────────────────
$whereClauses = ["1=1"];
$params = [];
$types  = "";

if ($category_id > 0) {
    $whereClauses[] = "p.product_id IN (SELECT product_id FROM product_categories WHERE category_id = ?)";
    $params[] = $category_id;
    $types   .= "i";
}

if ($search !== "") {
    $whereClauses[] = "p.product_name LIKE ?";
    $params[] = "%$search%";
    $types   .= "s";
}

$whereSQL = implode(" AND ", $whereClauses);

// ─── Sorting ───────────────────────────────────────────────────────
switch ($sort) {
    case 'price_asc':
        $orderSQL = "p.price ASC";
        break;
    case 'price_desc':
        $orderSQL = "p.price DESC";
        break;
    case 'trending':
        // If you later add a `views` or `sales_count` column, replace here
        $orderSQL = "p.product_id DESC";
        break;
    case 'latest':
    default:
        $orderSQL = "p.product_id DESC";
        break;
}

// ─── Main query ────────────────────────────────────────────────────
// Uses subqueries to avoid GROUP BY while still fetching category_name & image
$sql = "
    SELECT
        p.product_id AS id,
        p.product_name AS name,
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
        ) AS category_name
    FROM products p
    WHERE $whereSQL
    ORDER BY $orderSQL
    LIMIT ? OFFSET ?
";

$params[] = $limit;
$params[] = $offset;
$types   .= "ii";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Query preparation failed: " . $conn->error]);
    exit();
}

$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

// ─── Count query for pagination ────────────────────────────────────
$countSql    = "SELECT COUNT(*) AS total FROM products p WHERE $whereSQL";
$countParams = array_slice($params, 0, -2);   // remove limit & offset
$countTypes  = substr($types, 0, -2);

$countStmt = $conn->prepare($countSql);
if (!empty($countParams)) {
    $countStmt->bind_param($countTypes, ...$countParams);
}
$countStmt->execute();
$totalRow   = $countStmt->get_result()->fetch_assoc();
$total      = (int)$totalRow['total'];
$totalPages = (int)ceil($total / $limit);

echo json_encode([
    "status" => "success",
    "data"   => $products,
    "pagination" => [
        "current_page"  => $page,
        "total_pages"   => $totalPages,
        "total_items"   => $total,
        "items_per_page" => $limit
    ]
]);
?>
