<?php
include 'db.php';

$sql = "CREATE TABLE IF NOT EXISTS `orders` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `order_id` varchar(50) NOT NULL UNIQUE,
    `customer_name` varchar(100) NOT NULL,
    `phone` varchar(15) NOT NULL,
    `items` json NOT NULL,
    `total_amount` decimal(10,2) NOT NULL,
    `payment_method` varchar(50) DEFAULT 'COD',
    `status` enum('received','preparing','ready','out-for-delivery','delivered') DEFAULT 'received',
    `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (mysqli_query($conn, $sql)) {
    echo "✅ Orders table created successfully!";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
?>