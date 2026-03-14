<?php
/**
 * QUICK TEST — placeOrder with hardcoded test data
 * Visit: http://localhost/fullstack/backend_project/api/testOrder.php
 * DELETE this file after testing!
 */
include("../db/db.php");
header("Content-Type: text/html; charset=utf-8");

echo "<h2>📦 Order API Test</h2>";

// ── STEP 1: Find a valid user + check cart ──
$user_result = $conn->query("SELECT id FROM users LIMIT 1");
if (!$user_result || $user_result->num_rows === 0) {
    // Try alternate column name
    $user_result = $conn->query("SELECT user_id AS id FROM users LIMIT 1");
}

if (!$user_result || $user_result->num_rows === 0) {
    die("❌ No users found in database. Please create an account first.");
}
$user = $user_result->fetch_assoc();
$test_user_id = (int)$user['id'];

echo "<p>✅ Found user_id: <strong>$test_user_id</strong></p>";

// ── STEP 2: Check cart ──
$cart_result = $conn->query("SELECT c.product_id, c.quantity, p.price, p.product_name 
    FROM cart c JOIN products p ON c.product_id = p.product_id 
    WHERE c.user_id = $test_user_id");

if (!$cart_result || $cart_result->num_rows === 0) {
    echo "<p>⚠️  No cart items for user $test_user_id. Adding a test item...</p>";
    
    // Pick any product
    $prod = $conn->query("SELECT product_id FROM products LIMIT 1")->fetch_assoc();
    if (!$prod) die("❌ No products in DB either.");
    
    $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($test_user_id, {$prod['product_id']}, 1)
                  ON DUPLICATE KEY UPDATE quantity = 1");
    echo "<p>✅ Added product #{$prod['product_id']} to cart for test</p>";
    
    $cart_result = $conn->query("SELECT c.product_id, c.quantity, p.price, p.product_name 
        FROM cart c JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = $test_user_id");
}

$items = [];
$total = 0;
while ($row = $cart_result->fetch_assoc()) {
    $items[] = $row;
    $total += $row['price'] * $row['quantity'];
    echo "<p>🛒 Cart item: <strong>{$row['product_name']}</strong> × {$row['quantity']} = ₹{$row['price']}</p>";
}

$shipping = $total > 150 ? 0 : 15;
$grand = $total + $shipping;

echo "<p>💰 Subtotal: $total | Shipping: $shipping | <strong>Grand Total: $grand</strong></p>";

// ── STEP 3: Call placeOrder API via cURL ──
echo "<hr><h3>🚀 Making API call to placeOrder.php...</h3>";

$payload = json_encode([
    "user_id"        => $test_user_id,
    "full_name"      => "Test User Rahul",
    "phone"          => "9876543210",
    "address"        => "123 MG Road, Near City Mall",
    "city"           => "Ahmedabad",
    "state"          => "Gujarat",
    "zip_code"       => "380001",
    "country"        => "India",
    "notes"          => "",
    "payment_method" => "cod",
    "address_id"     => 0,
]);

$ch = curl_init("http://localhost/fullstack/backend_project/api/placeOrder.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<p>HTTP Status: <strong>$http_code</strong></p>";
echo "<p>Raw Response:</p><pre style='background:#f0f0f0;padding:10px;'>" . htmlspecialchars($response) . "</pre>";

$json = json_decode($response, true);
if (!$json) {
    echo "<p>❌ Invalid JSON response — PHP may have an error above</p>";
} elseif ($json['status'] === 'success') {
    $order_id = $json['order_id'];
    echo "<h3 style='color:green'>✅ Order placed! order_id = $order_id</h3>";
    
    // Verify in DB
    $verify = $conn->query("SELECT * FROM orders WHERE id = $order_id");
    if ($verify && $verify->num_rows > 0) {
        $row = $verify->fetch_assoc();
        echo "<h3>📋 Order in Database:</h3><table border='1' cellpadding='6' style='border-collapse:collapse'>";
        foreach ($row as $col => $val) {
            echo "<tr><td><strong>$col</strong></td><td>" . htmlspecialchars((string)$val) . "</td></tr>";
        }
        echo "</table>";
    }
} else {
    echo "<h3 style='color:red'>❌ Error: " . htmlspecialchars($json['message']) . "</h3>";
}
?>
