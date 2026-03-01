<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

$sql = "
SELECT 
    Orders.order_id, 
    Food.food_name, 
    Orders.quantity, 
    Orders.order_date, 
    Orders.status,
    (Orders.quantity * Food.price) AS total_price
FROM Orders
JOIN Food ON Orders.food_id = Food.food_id
WHERE Orders.customer_id = ?
ORDER BY Orders.order_id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - FoodieHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    🍔 FoodieHub
    <div>
        <a href="place_order.php">Order More</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="card" style="width:90%; margin-top:30px;">

<h2 style="text-align:center;">🧾 My Order History</h2>

<table>
<tr>
    <th>Order ID</th>
    <th>Food</th>
    <th>Quantity</th>
    <th>Total Price</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php if ($result->num_rows > 0) { ?>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['order_id'] ?></td>
        <td><?= $row['food_name'] ?></td>
        <td><?= $row['quantity'] ?></td>
        <td style="font-weight:bold; color:#fc8019;">
            ₹<?= $row['total_price'] ?>
        </td>
        <td>
            <?php if($row['status']=="Pending"){ ?>
                <span style="color:red; font-weight:bold;">Pending</span>
            <?php } else { ?>
                <span style="color:green; font-weight:bold;">Delivered</span>
            <?php } ?>
        </td>
        <td><?= $row['order_date'] ?></td>
    </tr>
    <?php } ?>
<?php } else { ?>
<tr>
    <td colspan="6" style="text-align:center;">No orders yet</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>