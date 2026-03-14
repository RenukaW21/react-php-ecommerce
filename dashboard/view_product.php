<?php
session_start();
include("../db/db.php");


if (!isset($_SESSION['email'], $_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id']) || (int)$_GET['id'] <= 0) {
    die("Invalid product ID");
}

$product_id = (int)$_GET['id'];
// $user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT * FROM products WHERE product_id = ?"
);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

// if ($result->num_rows === 0) {
//     die("Access denied");
// }

if ($result->num_rows === 0) {
    die("Product not found");
}

$product = $result->fetch_assoc();


$catStmt = $conn->prepare(
    "SELECT c.category_name 
     FROM product_categories pc
     JOIN categories c ON pc.category_id = c.category_id
     WHERE pc.product_id = ?"
);
$catStmt->bind_param("i", $product_id);
$catStmt->execute();
$cats = $catStmt->get_result();

$catNames = [];
while ($c = $cats->fetch_assoc()) {
    $catNames[] = htmlspecialchars($c['category_name']);
}


$imgStmt = $conn->prepare(
    "SELECT image_path FROM product_images WHERE product_id = ?"
);
$imgStmt->bind_param("i", $product_id);
$imgStmt->execute();
$images = $imgStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product - Admin Panel</title>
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
            max-width: 600px;
            text-align: left;
        }
        .view-card h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #1a233a;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-group {
            margin-bottom: 0; /* Let grid handle gap */
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            background-color: #f7fafc;
        }
        .info-group.full-width {
            grid-column: 1 / -1;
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
            line-height: 1.5;
        }
        .gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        .gallery img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: transform 0.2s;
        }
        .gallery img:hover {
            transform: scale(1.05);
        }
        .center-actions {
            text-align: center;
            margin-top: 30px;
        }
        .action-btn {
            display: inline-block;
            padding: 10px 25px;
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
        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #718096;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="view-container">
        <div class="view-card">
            <h2>Product Details</h2>
            
            <div class="info-grid">
                <div class="info-group">
                    <span class="label">Product Name</span>
                    <span class="value"><?= htmlspecialchars($product['product_name']) ?></span>
                </div>

                <div class="info-group">
                    <span class="label">Price</span>
                    <span class="value">₹<?= htmlspecialchars($product['price']) ?></span>
                </div>

                <div class="info-group full-width">
                    <span class="label">Description</span>
                    <span class="value"><?= nl2br(htmlspecialchars($product['description'])) ?></span>
                </div>

                <div class="info-group full-width">
                    <span class="label">Categories</span>
                    <span class="value">
                        <?= $catNames ? implode(", ", $catNames) : "None" ?>
                    </span>
                </div>

                <div class="info-group full-width">
                    <span class="label">Images</span>
                    <div class="gallery">
                        <?php while ($img = $images->fetch_assoc()) { ?>
                            <a href="../uploads/<?= htmlspecialchars($img['image_path']) ?>" target="_blank">
                                <img src="../uploads/<?= htmlspecialchars($img['image_path']) ?>" alt="Product Image">
                            </a>
                        <?php } ?>
                        <?php if ($images->num_rows == 0) echo "<span style='font-size:13px; color:#a0aec0;'>No images found.</span>"; ?>
                    </div>
                </div>
            </div>

            <div class="center-actions">
                <a href="update_product.php?id=<?= $product_id ?>" class="action-btn">Edit Product</a>
                <br>
                <a href="product.php" class="back-link">← Back to Product List</a>
            </div>
        </div>
    </div>
</body>
</html>