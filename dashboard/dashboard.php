<?php 

session_start();
include("../db/db.php");

if(!isset($_SESSION['email'])){
    header("Location: ../auth/login.php");
    exit(); 
}


$user_id = $_SESSION['user_id'];
$user_fetch = $conn->query("SELECT name FROM users WHERE user_id = '$user_id'");
$user_name = $user_fetch->fetch_assoc()['name'] ?? 'User';


$total_users = $conn->query("SELECT COUNT(*) AS total FROM users" )->fetch_assoc()['total'];
$total_categories = $conn->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc()['total'];
$total_products   = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];


$products   = $conn->query("SELECT * FROM products ORDER BY product_id DESC LIMIT 4");
$users      = $conn->query("SELECT * FROM users ORDER BY user_id DESC LIMIT 5");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../style/dashboard.css">
 
   
</head>
<body>

  <div class="dashboard-container">
    

    <?php include 'sidebar.php'; ?>


    <main class="main-content">
        <div class="welcome-header">
            <h1>Welcome, <?= htmlspecialchars($user_name) ?></h1>
        </div>

    
        <div class="cards-container">
            
            <div class="card card-green">
                <div class="card-content">
                    <a href="category.php"><h3>Total Categories</h3></a>
                    <p><?= $total_categories ?></p>
                </div>
            </div>

            <div class="card card-blue">
                <div class="card-content">
                    <a href="product.php"><h3>Total Products</h3></a>
                    <p><?= $total_products ?></p>
                </div>
            </div>

            <div class="card card-orange">
                <div class="card-content">
                    <a href="users.php"><h3>Total Users</h3></a>
                    <p><?= $total_users ?></p>
                </div>
            </div>

        </div>

    
        <div class="tables-container">
            
        
            <div class="table-card">
                <div class="card-header">
                    <h2>PRODUCTS</h2>
                    <a href="product.php" class="btn-sm">View All</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>MRP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sno = 1;
                        while ($row = $products->fetch_assoc()) { 
                        
                            $p_id = $row['product_id'];
                            $cat_query = $conn->query("SELECT c.category_name FROM product_categories pc JOIN categories c ON pc.category_id = c.category_id WHERE pc.product_id = $p_id LIMIT 1");
                            $cat_name = $cat_query->num_rows > 0 ? $cat_query->fetch_assoc()['category_name'] : '-';
                        ?>
                        <tr>
                            <td><?= $sno++ ?></td>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td><?= htmlspecialchars($cat_name) ?></td>
                            <td><?= $row['price'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        
            <div class="table-card">
                <div class="card-header">
                    <h2>USERS</h2>
                    <a href="users.php" class="btn-sm">View All</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sno=1;
                        while($row = $users->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $sno++?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>

    </main>
  </div>

</body>
</html>