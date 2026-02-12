<?php
session_start();
include("../db/db.php");


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$sql_user = "SELECT user_id, name, email, created_at 
             FROM users 
             WHERE user_id = ?";

$stmt_user = $conn->prepare($sql_user);
if (!$stmt_user) {
    die("User query failed: " . $conn->error);
}

$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user = $result_user->fetch_assoc();
$stmt_user->close();

$sql_products = "SELECT p.product_name, c.category_name
                 FROM products p
                 INNER JOIN categories c 
                 ON p.category_id = c.category_id
                 WHERE p.user_id = ?";

$stmt_products = $conn->prepare($sql_products);
if (!$stmt_products) {
    die("Product query failed: " . $conn->error);
}

$stmt_products->bind_param("i", $user_id);
$stmt_products->execute();
$result_products = $stmt_products->get_result();

$products = [];
while ($row = $result_products->fetch_assoc()) {
    $products[] = $row;
}

$stmt_products->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
 
</head>
<body>

<div class="profile-card">
    <?php if ($user) { ?>
        <h2><?php echo htmlspecialchars($user['name']); ?></h2>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        <p>Joined: <?php echo date("F j, Y", strtotime($user['created_at'])); ?></p>

        <div class="products">
            <h3>Products Added:</h3>
            <ul>
                <?php if (!empty($products)) {
                    foreach ($products as $p) { ?>
                        <li>
                            <?php echo htmlspecialchars($p['product_name']); ?>
                            (Category: <?php echo htmlspecialchars($p['category_name']); ?>)
                        </li>
                <?php }
                } else { ?>
                    <li>No products added yet</li>
                <?php } ?>
            </ul>
        </div>
         <div class="categories">
            <h3>Categories Added:</h3>
            <ul>
                <?php if (!empty($products)) {
                    foreach ($products as $p) { ?>
                        <li>
                            <?php echo htmlspecialchars($p['product_name']); ?>
                            (Category: <?php echo htmlspecialchars($p['category_name']); ?>)
                        </li>
                <?php }
                } else { ?>
                    <li>No categories added yet</li>
                <?php } ?>
            </ul>
        </div>
    <?php } else { ?>
        <p>User not found.</p>
    <?php } ?>

    <p><a href="logout.php">Logout</a></p>
</div>

</body>
</html>
