<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Get latest order of this customer
$result = $conn->query("
SELECT order_id FROM Orders
WHERE customer_id = $customer_id
ORDER BY order_id DESC
LIMIT 1
");

$row = $result->fetch_assoc();
$order_id = $row['order_id'];

// Update status to Paid
$conn->query("
UPDATE Orders 
SET status='Paid' 
WHERE order_id = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>FoodieHub - Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    🍔 FoodieHub
</div>

<div class="card" style="text-align:center;">
    <h2 style="color:green;">🎉 Payment Successful!</h2>
    <p>Your order has been confirmed.</p>

    <a href="place_order.php">
        <button>Order More</button>
    </a>
</div>

</body>
</html>