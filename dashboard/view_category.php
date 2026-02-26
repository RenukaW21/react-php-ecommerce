<?php
session_start();
include("../db/db.php");

if (!isset($_SESSION['email'])) {
    header("Location: ../auth/login.php");
    exit();
}

// if(!isset($_GET['id']) || (int)$_GET['id'] <=0){
//     die("Invalid category ID");
// }


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = $conn->query("SELECT * FROM categories WHERE category_id=$id")->fetch_assoc();

if (!$category) {
    echo "Category not found.";
    exit();
}

// Fetch parents
$parentRes = $conn->query("SELECT c.category_name 
                           FROM category_parents cp 
                           JOIN categories c ON cp.parent_id=c.category_id 
                           WHERE cp.category_id=$id");
$parentNames = [];
while ($pr = $parentRes->fetch_assoc()) {
    $parentNames[] = htmlspecialchars($pr['category_name']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Category - Admin Panel</title>
    <link rel="stylesheet" href="../style/dashboard.css">
    <style>
        .view-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            width: 100%;
        }
        .view-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
        }
        .info-group {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            background-color: #f7fafc; /* Slightly lighter than main bg to stand out on white, or match page */
            text-align: left;
        }
        .label {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            text-transform: uppercase;
            color: #718096;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .value {
            font-size: 16px;
            color: #2d3748;
            font-weight: 500;
        }
        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #3d71e1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .action-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #3d71e1;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .action-btn:hover {
            background-color: #2b5cc5;
        }
    </style>
</head>
<body>
    <div class="view-container">
        <div class="view-card">
            <h2 style="margin-bottom: 30px; color: #1a233a;">Category Details</h2>
            
            <div class="info-group">
                <span class="label">Category Name</span>
                <span class="value"><?= htmlspecialchars($category['category_name']) ?></span>
            </div>

            <div class="info-group">
                <span class="label">Parent Categories</span>
                <span class="value">
                    <?= $parentNames ? implode(", ", $parentNames) : "None" ?>
                </span>
            </div>

            <a href="update_category.php?id=<?= $id ?>" class="action-btn">Edit Category</a>
            <br>
            <br>
            <a href="category.php" class="back-link">← Back to Category List</a>
        </div>
    </div>
</body>
</html>
