<?php
include("../db/db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

$input = json_decode(file_get_contents("php://input"), true);
if (!$input) {
    $input = $_POST;
}

// ── Validate required fields ───────────────────────────────────────────────
if (!isset($input['user_id'])) {
    echo json_encode(["status" => "error", "message" => "user_id is required"]);
    exit();
}

$user_id        = (int)$input['user_id'];
$payment_method = isset($input['payment_method']) ? trim($input['payment_method']) : 'cod';

// Shipping fields
$full_name = isset($input['full_name']) ? trim($input['full_name']) : '';
$phone     = isset($input['phone'])     ? trim($input['phone'])     : '';
$address   = isset($input['address'])   ? trim($input['address'])   : '';
$city      = isset($input['city'])      ? trim($input['city'])      : '';
$state     = isset($input['state'])     ? trim($input['state'])     : '';
$zip_code  = isset($input['zip_code'])  ? trim($input['zip_code'])  : '';
$country   = isset($input['country'])   ? trim($input['country'])   : 'India';
$notes     = isset($input['notes'])     ? trim($input['notes'])     : '';

// Validate required shipping fields
if (empty($full_name) || empty($phone) || empty($address) || empty($city) || empty($state) || empty($zip_code)) {
    echo json_encode([
        "status"  => "error",
        "message" => "All shipping fields are required: full_name, phone, address, city, state, zip_code"
    ]);
    exit();
}

// ── Start Transaction ──────────────────────────────────────────────────────
$conn->begin_transaction();

try {
    // 1. Fetch cart items
    $cart_stmt = $conn->prepare(
        "SELECT c.product_id, c.quantity, p.price, p.product_name
         FROM cart c
         JOIN products p ON c.product_id = p.product_id
         WHERE c.user_id = ?"
    );
    if (!$cart_stmt) {
        throw new Exception("DB prepare error (cart): " . $conn->error);
    }
    $cart_stmt->bind_param("i", $user_id);
    $cart_stmt->execute();
    $cart_result = $cart_stmt->get_result();

    if ($cart_result->num_rows === 0) {
        throw new Exception("Your cart is empty");
    }

    $total_amount = 0;
    $items = [];
    while ($row = $cart_result->fetch_assoc()) {
        $total_amount += $row['price'] * $row['quantity'];
        $items[] = $row;
    }

    // 2. Calculate shipping cost
    $shipping_cost = ($total_amount > 150) ? 0.00 : 15.00;
    $grand_total   = $total_amount + $shipping_cost;

    // 3. Insert into orders table using CORRECT column names
    //    order_status ENUM: 'pending','shipped','delivered','cancelled'
    //    payment_status ENUM: 'pending','paid','failed'
    //    We store payment method (cod/upi/card) appended to notes for reference.
    $payment_note = "Payment method: " . $payment_method;
    $full_notes   = $notes ? ($notes . " | " . $payment_note) : $payment_note;

    // Columns: 13 total
    // VALUES:  ?(user_id) ?(total) ?(shipping) 'pending'(order_status) 'pending'(payment_status)
    //          ?(full_name) ?(phone) ?(address) ?(city) ?(state) ?(zip) ?(country) ?(notes)
    // = 3? + 2 literals + 8? = 13 values ✓
    $order_sql = "INSERT INTO `orders`
        (`user_id`, `total_amount`, `shipping_cost`, `order_status`, `payment_status`,
         `full_name`, `phone`, `address`, `city`, `state`, `zip_code`, `country`, `notes`)
        VALUES (?, ?, ?, 'pending', 'pending', ?, ?, ?, ?, ?, ?, ?, ?)";

    $order_stmt = $conn->prepare($order_sql);

    if (!$order_stmt) {
        throw new Exception("DB prepare error (order insert): " . $conn->error);
    }

    // Types: i=int, d=double, s=string
    // user_id(i), total_amount(d), shipping_cost(d),
    // full_name(s), phone(s), address(s), city(s), state(s), zip_code(s), country(s), notes(s)
    $order_stmt->bind_param(
        "iddssssssss",
        $user_id,
        $grand_total,
        $shipping_cost,
        $full_name,
        $phone,
        $address,
        $city,
        $state,
        $zip_code,
        $country,
        $full_notes
    );

    if (!$order_stmt->execute()) {
        throw new Exception("Failed to insert order: " . $order_stmt->error);
    }

    $order_id = $conn->insert_id;

    // 4. Insert order items
    $item_stmt = $conn->prepare(
        "INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`)
         VALUES (?, ?, ?, ?)"
    );
    if (!$item_stmt) {
        throw new Exception("DB prepare error (order_items): " . $conn->error);
    }

    foreach ($items as $item) {
        $item_stmt->bind_param(
            "iiid",
            $order_id,
            $item['product_id'],
            $item['quantity'],
            $item['price']
        );
        if (!$item_stmt->execute()) {
            throw new Exception("Failed to insert order item: " . $item_stmt->error);
        }
    }

    // 5. Reduce stock (only if stock column exists - wrap in try-catch so it does not fail the whole order)
    try {
        $stock_stmt = $conn->prepare(
            "UPDATE `products` SET `stock` = `stock` - ? WHERE `product_id` = ? AND `stock` IS NOT NULL AND `stock` > 0"
        );
        if ($stock_stmt) {
            foreach ($items as $item) {
                $stock_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
                $stock_stmt->execute();
            }
        }
    } catch (Exception $e) {
        // Ignore stock reduce errors (column might not exist)
    }

    // 5.5 Save address automatically to the address book
    try {
        $addr_stmt = $conn->prepare(
            "INSERT INTO `addresses` (`user_id`, `address`, `city`, `state`, `zip_code`, `country`, `full_name`, `phone`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if ($addr_stmt) {
            $addr_stmt->bind_param("isssssss", $user_id, $address, $city, $state, $zip_code, $country, $full_name, $phone);
            $addr_stmt->execute();
        }
    } catch (Exception $e) {
        // Ignore address save errors
    }

    // 6. Clear user's cart
    $clear_stmt = $conn->prepare("DELETE FROM `cart` WHERE `user_id` = ?");
    if (!$clear_stmt) {
        throw new Exception("DB prepare error (clear cart): " . $conn->error);
    }
    $clear_stmt->bind_param("i", $user_id);
    $clear_stmt->execute();

    // 7. Commit
    $conn->commit();

    echo json_encode([
        "status"        => "success",
        "message"       => "Order placed successfully",
        "order_id"      => $order_id,
        "total_amount"  => $grand_total,
        "shipping_cost" => $shipping_cost,
        "items_count"   => count($items)
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        "status"  => "error",
        "message" => $e->getMessage()
    ]);
}
?>
