<?php
session_start();
include "../db/db.php";

if (!isset($_SESSION['email'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = $conn->query("SELECT * FROM categories WHERE category_id=$id")->fetch_assoc();

if (!$category) {
    echo "Category not found.";
    exit();
}

$all_categories = $conn->query("SELECT * FROM categories WHERE category_id != $id ORDER BY category_name ASC");

$current_parents = [];
$cp_result = $conn->query("SELECT parent_id FROM category_parents WHERE category_id=$id");
while ($row = $cp_result->fetch_assoc()) {
    $current_parents[] = $row['parent_id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name = trim($_POST['category_name']);
    $parent_ids = !empty($_POST['parent_ids']) ? $_POST['parent_ids'] : [];
    
    if ($name != "") {
      
        $stmt = $conn->prepare("UPDATE categories SET category_name=? WHERE category_id=?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();

        $conn->query("DELETE FROM category_parents WHERE category_id=$id");

        foreach ($parent_ids as $pid) {
            $stmt = $conn->prepare("INSERT INTO category_parents (category_id, parent_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $id, $pid);
            $stmt->execute();
        }

        header("Location: category.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Category - Admin Panel</title>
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
            max-width: 500px;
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
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            color: #2d3748;
        }
        .form-group select {
            height: 150px; 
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
    </style>
</head>
<body>
    <div class="update-container">
        <div class="update-card">
            <h2 style="margin-bottom: 25px; text-align: center; color: #1a233a;">Update Category</h2>
            
            <form method="post">
                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="category_name" value="<?= htmlspecialchars($category['category_name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Parent Categories (Hold Ctrl to select multiple)</label>
                    <select name="parent_ids[]" multiple>
                        <?php while ($cat = $all_categories->fetch_assoc()) { ?>
                            <option value="<?= $cat['category_id'] ?>" <?= in_array($cat['category_id'], $current_parents) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <button type="submit" name="update" class="btn-update">Update Category</button>
            </form>

            <a href="category.php" class="back-link">← Back to Category List</a>
        </div>
    </div>
</body>
</html>
