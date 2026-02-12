<?php

include '../db/db.php'; 
$parents = $conn->query("SELECT category_id, category_name FROM categories");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $category_name = trim($_POST['category_name']);
    $parent_ids = !empty($_POST['parent_ids']) ? $_POST['parent_ids'] : [];

    if ($category_name != "") {
 
        $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->bind_param("s", $category_name);
        $stmt->execute();

        $category_id = $conn->insert_id;

        foreach ($parent_ids as $pid) {
            $stmt = $conn->prepare("INSERT INTO category_parents (category_id, parent_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $category_id, $pid);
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
    <title>Add Category</title>
    <link rel="stylesheet" href="../style/dashboard.css">
    <link rel="stylesheet" href="../style/add_category.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content" style="display: flex; justify-content: center; align-items: flex-start;">
            <div class="add-category-container">
                <div class="form-header">
                    <h2>Add New Category</h2>
                </div>
                <form method="post" class="category-form">
                    <div class="form-group">
                        <label for="category_name">Category Name</label>
                        <input type="text" id="category_name" name="category_name" placeholder="Enter category name" required>
                    </div>

                    <div class="form-group">
                        <label for="parent_ids">Parent Categories (Optional)</label>
                        <select name="parent_ids[]" id="parent_ids" multiple class="category-select">
                            <!-- <option value="">select Parent category</option> -->
                            <?php while ($p = $parents->fetch_assoc()) { ?>
                                <option value="<?= $p['category_id'] ?>">
                                    <?= htmlspecialchars($p['category_name']) ?>
                                </option>
                            <?php } ?>
                        </select>
                        <small>Hold Ctrl to select muitiple</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="add" class="btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>