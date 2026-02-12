<?php
session_start();
include "../db/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $email    = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    if ($email == "" || $password == "") {
        echo "Email and password required";
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        
        if (password_verify($password, $user['password'])) {

            $_SESSION['email']   = $user['email'];
            $_SESSION['user_id'] = $user['user_id'];

            header("Location: ../dashboard/dashboard.php");
            exit();

        } else {
            echo "Wrong password";
        }
    } else {
        echo "Email not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" href="style.css">

</head>
<body>
    <div class="signup-container">
    <h2>Login</h2>
    <form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <h5 ><span  style="color: #888888; text-align: center;">Don't have an account? <a href="signup.php" style="color: #1a73e8; text-decoration: none;">Sign Up</a></span></h5>
    <button type="submit" name="login">Login</button>
</form>
  </div>
</body>
</html>

