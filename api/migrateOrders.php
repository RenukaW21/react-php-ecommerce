<?php
/**
 * ONE-TIME MIGRATION — adds shipping detail columns to the orders table.
 * Run once by visiting: http://localhost/fullstack/backend_project/api/migrateOrders.php
 * Then you can delete this file.
 */
include("../db/db.php");

header("Content-Type: text/plain");

$queries = [
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS shipping_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS full_name    VARCHAR(150) DEFAULT NULL",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS phone        VARCHAR(20)  DEFAULT NULL",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS address      TEXT         DEFAULT NULL",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS city         VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS state        VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS zip_code     VARCHAR(20)  DEFAULT NULL",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS country      VARCHAR(100) DEFAULT 'India'",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS notes        TEXT         DEFAULT NULL",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP",
];

$errors = 0;
foreach ($queries as $sql) {
    if ($conn->query($sql)) {
        echo "OK : $sql\n";
    } else {
        echo "ERR: " . $conn->error . " | $sql\n";
        $errors++;
    }
}

echo "\n" . ($errors === 0 ? "Migration completed successfully." : "Migration finished with $errors error(s).") . "\n";
?>
