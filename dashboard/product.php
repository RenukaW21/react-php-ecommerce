<?php
include "../db/db.php";
session_start();
if(!isset($_SESSION['email'])){
    header("Location: ../auth/login.php");
    exit();
}
// $product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
// if ($product_id <= 0) {
//     die("Invalid product ID");
// }

// $user_id = $_SESSION['user_id'];

// $sql = "SELECT * FROM products WHERE id = ? AND user_id = ?";
// $stmt = $conn->prepare($sql);
// $stmt->bind_param("ii", $product_id, $user_id);
// $stmt->execute();
// $result = $stmt->get_result();

// if ($result->num_rows === 0) {
//     die("You are not authorized to view this product.");
// }

// $product = $result->fetch_assoc();

// if ($_SESSION['role'] === 'admin') {
//     $sql = "SELECT * FROM products WHERE id = ?";
//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("i", $product_id);
// } else {
//     $sql = "SELECT * FROM products WHERE id = ? AND user_id = ?";
//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("ii", $product_id, $user_id);
// }


// Add product
// if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
//     $name        = trim($_POST['product_name']);
//     $price       = $_POST['price'];
//     $description = $_POST['description'];

//     $stmt = $conn->prepare("INSERT INTO products (product_name, price, description) VALUES (?, ?, ?)");
//     $stmt->bind_param("sds", $name, $price, $description);
//     $stmt->execute();
//     $product_id = $conn->insert_id;

    
//     if (!empty($_POST['categories'])) {
//         foreach ($_POST['categories'] as $cat_id) {
//             $stmt = $conn->prepare("INSERT INTO product_categories (product_id, category_id) VALUES (?, ?)");
//             $stmt->bind_param("ii", $product_id, $cat_id);
//             $stmt->execute();
//         }
//     }

    
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['name'] as $key => $image_name) {
            $tmp     = $_FILES['images']['tmp_name'][$key];
            $newName = time() . "_" . rand(1000, 9999) . "_" . basename($image_name);

            if (!is_dir("uploads/products")) {
                mkdir("uploads/products", 0777, true);
            }

            move_uploaded_file($tmp, "uploads/products/" . $newName);

            $stmt = $conn->prepare("INSERT INTO product_images (product_id, image_path) VALUES (?, ?)");
            $stmt->bind_param("is", $product_id, $newName);
            $stmt->execute();
        }
    }



if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $imgs = $conn->query("SELECT image_path FROM product_images WHERE product_id=$id");
    while ($img = $imgs->fetch_assoc()) {
        $filePath = "../uploads/" . $img['image_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $conn->query("DELETE FROM product_images WHERE product_id=$id");
    $conn->query("DELETE FROM product_categories WHERE product_id=$id");
    $conn->query("DELETE FROM products WHERE product_id=$id");
}

//Pagination
$limit = 5; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;


$result_count = $conn->query("SELECT COUNT(*) AS total FROM products");
$total_products = $result_count->fetch_assoc()['total'];
$total_pages = ceil($total_products / $limit);
$offset = ($page - 1) * $limit;


$products = $conn->query("SELECT * FROM products ORDER BY product_id ASC LIMIT $limit OFFSET $offset");
$categories = $conn->query("SELECT * FROM categories ORDER BY category_id ASC");

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Products</title>
    <link rel="stylesheet" href="../style/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
     
        <?php include 'sidebar.php'; ?>
  
        <div class="main-content">
           
            <div class="welcome-header">
                <h1>Product Management</h1>
                <div class="user" style="font-size: 14px; color: #718096;">Logged in as: <?= htmlspecialchars($_SESSION['email']); ?></div>
            </div>
          
            <div class="table-card">
                <div class="card-header">
            <h2>Products</h2>
            <div class="header-actions">
                <input type="text" id="productSearch" placeholder="Search products..." style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none; margin-right: 180px;">
                <a href="add_product.php" class="btn-add">Add Product</a>
            </div>
        </div>

                <div style="overflow-x: auto;">
                    <table id="productTable">
                        <tr>
                            <th>S.No</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                        <?php 
                        $sno = 1; 
                        while ($row = $products->fetch_assoc()) { 
                        ?>
                            <tr>
                                <td><?= $sno++ ?></td>
                                <td><?= htmlspecialchars($row['product_name']) ?></td>
                                <td>₹<?= $row['price'] ?></td>
                                <td class="action"> 
                                    <a href="update_product.php?id=<?= $row['product_id'] ?>">Update</a> |
                                    <a href="view_product.php?id=<?= $row['product_id'] ?>">View</a> |
                                    <a href="?delete=<?= $row['product_id'] ?>" onclick="return confirm('Are you sure to delete this product?')" class="delete">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>

  <div class="pagination" style="margin-top:15px;">
  <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>" class="page-link">Prev</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
    <a href="?page=<?= $i ?>" class="page-link <?= ($i == $page) ? 'active' : '' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $total_pages): ?>
    <a href="?page=<?= $page + 1 ?>" class="page-link">Next</a>
    <?php endif; ?>
</div>

            </div> 
        </div>
    </div> 
    </div>
</div>

<script>
document.getElementById('productSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#productTable tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

</body>
</html>
