<?php


session_start();
include '../db/db.php';

$categories = $conn->query("SELECT category_id, category_name FROM categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name        = trim($_POST['product_name']);
    $price       = floatval($_POST['price']);
    $description = trim($_POST['description']);


    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO products (product_name, price, description, user_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdsi", $name, $price, $description, $user_id);
    $stmt->execute();
    $product_id = $conn->insert_id;
    $stmt->close();

    if (!empty($_POST['categories'])) {
        $stmtCat = $conn->prepare("INSERT INTO product_categories (product_id, category_id) VALUES (?, ?)");
        foreach ($_POST['categories'] as $cat_id) {
            $stmtCat->bind_param("ii", $product_id, $cat_id);
            $stmtCat->execute();
        }
        $stmtCat->close();
    }


    if (!empty($_FILES['images']['name'][0])) {
        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $fileName = basename($_FILES['images']['name'][$key]);
            $targetFile = $uploadDir . time() . "_" . $fileName;

            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($fileType, $allowedTypes)) {
                continue;
            }

            if (move_uploaded_file($tmp_name, $targetFile)) {
                $stmtImg = $conn->prepare("INSERT INTO product_images (product_id, image_path) VALUES (?, ?)");
                $stmtImg->bind_param("is", $product_id, $targetFile);
                $stmtImg->execute();
                $stmtImg->close();
            }
        }
    }

  
    header("Location: product.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="../style/dashboard.css">
    <link rel="stylesheet" href="../style/add_product.css">
    <style>
        /* Inline styles removed in favor of external CSS */
    </style>
    <script>
        function addImageInput() {
            const div = document.createElement('div');
            div.classList.add('image-input-group');
            div.innerHTML = '<input type="file" name="images[]" accept="image/*" onchange="previewImages(this)">';
            document.getElementById('imageInputs').appendChild(div);
        }

        function previewImages(input) {
            const preview = document.getElementById('preview');
            
             if (input.files) {
                for (let file of input.files) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        preview.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                }
            }
        }
    </script>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content" style="display: flex; justify-content: center; align-items: flex-start;">
            <div class="add-product-container">
                <div class="form-header">
                    <h2>Add New Product</h2>
                </div>
                <form method="post" enctype="multipart/form-data" class="product-form">
                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" id="product_name" name="product_name" placeholder="Enter product name" required>
                    </div>

                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" step="0.01" id="price" name="price" placeholder="0.00" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Enter product description..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="categories">Categories</label>
                        <select name="categories[]" id="categories" multiple class="category-select">
                            <?php while ($cat = $categories->fetch_assoc()) { ?>
                                <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                            <?php } ?>
                        </select>
                        <small>Hold Ctrl to select multiple.</small>
                    </div>

                    <div class="form-group image-section">
                        <label>Product Images</label>
                        <div id="imageInputs">
                            <div class="image-input-group">
                                <input type="file" name="images[]" accept="image/*" onchange="previewImages(this)">
                            </div>
                        </div>
                        <button type="button" class="btn-secondary" onclick="addImageInput()">+ Add Another Image</button>
                    </div>

                    <div id="preview" class="image-preview-container"></div>

                    <div class="form-actions">
                        <button type="submit" name="add_product" class="btn-primary">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>