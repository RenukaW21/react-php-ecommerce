<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h2>Admin Panel</h2>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li>
                <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                  Dashboard
                </a>
            </li>
            <li>
                <a href="category.php" class="<?= $current_page == 'category.php' ? 'active' : '' ?>">
                 Categories
                </a>
            </li>
            <li>
                <a href="product.php" class="<?= $current_page == 'product.php' ? 'active' : '' ?>">
                    Products
                </a>
            </li>
            <li>
                <a href="users.php" class="<?= $current_page == 'users.php' ? 'active' : '' ?>">
                   Users
                </a>
            </li>
            <!-- <li>
                <a href="profile.php" class="<?= $current_page == 'profile.php' ? 'active' : '' ?>">
                   Profile
                </a>
            </li> -->
            <li>
                <a href="../auth/logout.php" class="logout">
                    Logout
                </a>
            </li>


        </ul>
    </nav>
</aside>
