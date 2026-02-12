<?php


// header("Access-Control-Allow-Origin: http://127.0.0.1:5500");
// header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
// header("Access-Control-Allow-Headers: Content-Type");


session_start();
include "../db/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {

    $name     = trim($_POST['name']);
    $email    = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    // if ($name == "" || $email == "" || $password == "") {
    //     echo "All fields are required";
    //     exit();
    // }


    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "Email already registered";
        exit();
    }

    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);


    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $name, $email, $hashedPassword);
    $stmt->execute();


    // $_SESSION['email'] = $email;

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
<link rel="stylesheet" href="style.css">

</head>
<body>
  <div class="signup-container">
    <h2>Signup</h2>
    <form method="POST">
      <input type="text" name="name" placeholder="Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="signup">Signup</button>
    </form>
  </div>
</body>
</html>