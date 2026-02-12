<?php
session_start();
include "../db/db.php";

if(!isset($_SESSION['email'])){
    header("Location: ../auth/login.php");
    exit();
}

// Add category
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
    }
}

// Delete category
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM category_parents WHERE category_id=$id OR parent_id=$id");
    $conn->query("DELETE FROM categories WHERE category_id=$id");
}

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$result_count = $conn->query("SELECT COUNT(*) AS total FROM categories");
$total_categories = $result_count->fetch_assoc()['total'];
$total_pages = ceil($total_categories / $limit);


$categories = $conn->query("SELECT * FROM categories ORDER BY category_id ASC LIMIT $limit OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Categories</title>
    <link rel="stylesheet" href="../style/dashboard.css">
    <!-- <style>
        .pagination {
            display: flex;
            gap: 8px;
            margin-top: 15px;
        }
        .page-link {
            padding: 6px 12px;
            border: 1px solid #ccc;
            text-decoration: none;
            color: #333;
            border-radius: 4px;
        }
        .page-link:hover {
            background-color: #f0f0f0;
        }
        .page-link.active {
            background-color: #007bff;
            color: #fff;
            border-color: #007bff;
        }
    </style> -->
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <div class="welcome-header">
                <h1>Category Management</h1>
                <div class="user" style="font-size: 14px; color: #718096;">
                    Logged in as: <?= htmlspecialchars($_SESSION['email']); ?>
                </div>
            </div>
            <div class="table-card">
                <div class="card-header">
                    <h2>Categories</h2>
                    <div class="header-actions">
                        <input type="text" id="categorySearch" placeholder="Search categories..." 
                               style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none; margin-right: 180px;">
                        <a href="add_category.php" class="btn-add">+ Add Category</a>
                    </div>
                </div>
                <table id="categoryTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>Parents</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sno = $offset + 1; // start numbering correctly per page
                        while ($row = $categories->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $sno++ ?></td>
                                <td><?= htmlspecialchars($row['category_name']) ?></td>
                                <td>
                                    <?php
                                    $parentRes = $conn->query("SELECT c.category_name 
                                                               FROM category_parents cp 
                                                               JOIN categories c ON cp.parent_id=c.category_id 
                                                               WHERE cp.category_id={$row['category_id']}");
                                    $parentNames = [];
                                    while ($pr = $parentRes->fetch_assoc()) {
                                        $parentNames[] = htmlspecialchars($pr['category_name']);
                                    }
                                    echo $parentNames ? implode(", ", $parentNames) : "—";
                                    ?>
                                </td>
                                <td class="action">
                                    <a href="update_category.php?id=<?= $row['category_id'] ?>">Update</a> |
                                    <a href="view_category.php?id=<?= $row['category_id'] ?>">View</a> |
                                    <a href="?delete=<?= $row['category_id'] ?>" 
                                       onclick="return confirm('Are you sure to delete this category?')" 
                                       class="delete">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>" class="page-link">Prev</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>" 
                           class="page-link <?= ($i == $page) ? 'active' : '' ?>">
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

<script>
document.getElementById('categorySearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#categoryTable tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
</body>
</html>