<?php
session_start();
include "../db/db.php";

if (!isset($_SESSION['email'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $conn->query("SELECT * FROM products WHERE product_id=$id")->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit();
}
if (isset($_GET['delete_img'])) {
    $img_path = $_GET['delete_img'];
   
    $stmt = $conn->prepare("SELECT * FROM product_images WHERE product_id=? AND image_path=?");
    $stmt->bind_param("is", $id, $img_path);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $filePath = "uploads/products/" . $img_path;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        $stmt = $conn->prepare("DELETE FROM product_images WHERE product_id=? AND image_path=?");
        $stmt->bind_param("is", $id, $img_path);
        $stmt->execute();
    }
    header("Location: update_product.php?id=$id");
    exit();
}

$all_categories = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");

$assigned_cats = [];
$pc_res = $conn->query("SELECT category_id FROM product_categories WHERE product_id=$id");
while ($row = $pc_res->fetch_assoc()) {
    $assigned_cats[] = $row['category_id'];
}

// Handle Update
if (isset($_POST['update'])) {
    $name = trim($_POST['product_name']);
    $price = $_POST['price'];
    $description = $_POST['description'];
    $cat_ids = !empty($_POST['categories']) ? $_POST['categories'] : [];

 
    $stmt = $conn->prepare("UPDATE products SET product_name=?, price=?, description=? WHERE product_id=?");
    $stmt->bind_param("sdsi", $name, $price, $description, $id);
    $stmt->execute();


    $conn->query("DELETE FROM product_categories WHERE product_id=$id");
    foreach ($cat_ids as $cid) {
        $stmt = $conn->prepare("INSERT INTO product_categories (product_id, category_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $id, $cid);
        $stmt->execute();
    }

    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['name'] as $key => $image_name) {
            if ($_FILES['images']['error'][$key] === 0) {
                $tmp = $_FILES['images']['tmp_name'][$key];
                $newName = time() . "_" . rand(1000, 9999) . "_" . basename($image_name);
                
                if (!is_dir("uploads/products")) {
                    mkdir("uploads/products", 0777, true);
                }

                if (move_uploaded_file($tmp, "uploads/products/" . $newName)) {
                    $stmt = $conn->prepare("INSERT INTO product_images (product_id, image_path) VALUES (?, ?)");
                    $stmt->bind_param("is", $id, $newName);
                    $stmt->execute();
                }
            }
        }
    }

    header("Location: product.php");
    exit();
}

$product_images = $conn->query("SELECT * FROM product_images WHERE product_id=$id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product - Admin Panel</title>
    <link rel="stylesheet" href="../style/dashboard.css">
    <style>
        .update-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            width: 100%;
        }
        .update-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 40px;
            width: 100%;
            max-width: 600px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
        }
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            color: #2d3748;
        }
        .form-group textarea {
            resize: vertical;
            height: 100px;
        }
        .form-group select {
            height: 120px;
        }
        .btn-update {
            width: 100%;
            padding: 12px;
            background-color: #3d71e1;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-update:hover {
            background-color: #2b5cc5;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #718096;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            color: #3d71e1;
        }
        .current-images {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        .img-wrapper {
            position: relative;
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .img-delete {
            position: absolute;
            top: 2px;
            right: 2px;
            background: rgba(229, 62, 62, 0.9);
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            text-align: center;
            line-height: 20px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
        }
        .img-delete:hover {
            background: #c53030;
        }
    </style>
</head>
<body>
    <div class="update-container">
        <div class="update-card">
            <h2 style="margin-bottom: 25px; text-align: center; color: #1a233a;">Update Product</h2>
            
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Categories (Hold Ctrl to select multiple)</label>
                    <select name="categories[]" multiple>
                        <?php while ($cat = $all_categories->fetch_assoc()) { ?>
                            <option value="<?= $cat['category_id'] ?>" <?= in_array($cat['category_id'], $assigned_cats) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Current Images</label>
                    <div class="current-images">
                        <?php while ($img = $product_images->fetch_assoc()) { ?>
                            <div class="img-wrapper">
                                <img src="uploads/products/<?= htmlspecialchars($img['image_path']) ?>" alt="Product Image">
                                <a href="?id=<?= $id ?>&delete_img=<?= urlencode($img['image_path']) ?>" class="img-delete" onclick="return confirm('Delete this image?')">×</a>
                            </div>
                        <?php } ?>
                        <?php if ($product_images->num_rows == 0) echo "<span style='font-size:13px; color:#a0aec0;'>No images uploaded.</span>"; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>Add New Images</label>
                    <input type="file" name="images[]" multiple accept="image/*">
                </div>

                <button type="submit" name="update" class="btn-update">Update Product</button>
            </form>

            <a href="product.php" class="back-link">← Back to Product List</a>
        </div>
    </div>
</body>
</html>
