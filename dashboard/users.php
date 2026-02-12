<?php
include("../db/db.php");

session_start();

if(!isset($_SESSION['email'])){
    header("Location: ../auth/login.php");
    exit();
}

//paging
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$result_count = $conn->query("SELECT COUNT(*) AS total FROM users");
$total_users = $result_count->fetch_assoc()['total'];
$total_pages = ceil($total_users / $limit);


$users = $conn->query("SELECT * FROM users ORDER BY user_id ASC LIMIT $limit OFFSET $offset");


$sql = "
    SELECT u.user_id, u.name, u.email,
           p.product_id, p.product_name,
           GROUP_CONCAT(c.category_name SEPARATOR ', ') AS categories
    FROM users u
    LEFT JOIN products p ON u.user_id = p.user_id
    LEFT JOIN product_categories pc ON p.product_id = pc.product_id
    LEFT JOIN categories c ON pc.category_id = c.category_id
    GROUP BY u.user_id, u.name, u.email, p.product_id, p.product_name
    ORDER BY u.user_id ASC, p.product_id ASC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users</title>
    <link rel="stylesheet" href="../style/dashboard.css">
</head>
<body>

    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>

       <div class="main-content">
            <div class="welcome-header">
                <h1>User Management</h1>
            </div>

            <div class="table-card">
                 <div class="card-header">
                    <h2>All Users</h2>
                    <div class="header-actions">
                        <input type="text" id="userSearch" placeholder="Search users..." style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none;">
                    </div>
                </div>
                <table id="userTable">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>User Name</th>
                            <th>Product</th>
                            <th>Categories</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sno = 1; 
                        while ($row = $result->fetch_assoc()) { 
                        ?>
                            <tr>
                                <td><?= $sno++ ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['product_name'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($row['categories'] ?? '—') ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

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

<script>
document.getElementById('userSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#userTable tbody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

</body>
</html>