<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

/* Update Order Status */
if (isset($_GET['deliver'])) {
    $id = $_GET['deliver'];
    // Update status to 'Delivered'
    $conn->query("UPDATE Orders SET status='Delivered' WHERE order_id=$id");
}

/* Delete Food */
if (isset($_GET['delete_food'])) 
    $id = $_GET['delete_food'];

   /* Delete Food */
if (isset($_GET['delete_food'])) {
    $id = $_GET['delete_food'];

    // First, delete related payment records
    $conn->query("DELETE FROM Payment WHERE order_id IN (SELECT order_id FROM Orders WHERE food_id=$id)");

    // Then delete related orders
    $conn->query("DELETE FROM Orders WHERE food_id=$id");

    // Finally, delete food
    $conn->query("DELETE FROM Food WHERE food_id=$id");
}

/* Fetch Orders */
$orders = $conn->query("
SELECT Orders.order_id, Customer.name, Food.food_name, Orders.quantity, Orders.status, Orders.order_date
FROM Orders
JOIN Customer ON Orders.customer_id = Customer.customer_id
JOIN Food ON Orders.food_id = Food.food_id
ORDER BY Orders.order_id DESC
");

/* Fetch Food */
$foods = $conn->query("SELECT * FROM Food");
?>

<!DOCTYPE html>
<html>
<head>
    <title>FoodieHub - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    👑 Admin Panel - FoodieHub
    <div>
        <a href="add_food.php">Add Food</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="card" style="width:90%;">


<h2>📦 All Orders</h2>

<table>
<tr>
<th>ID</th>
<th>Customer</th>
<th>Food</th>
<th>Qty</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $orders->fetch_assoc()) { ?>
<tr>
<td><?= $row['order_id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['food_name'] ?></td>
<td><?= $row['quantity'] ?></td>
<td><?= $row['order_date'] ?></td>
<td>
    <?php if($row['status']=="Pending"){ ?>
        <span style="color:red; font-weight:bold;">Pending</span>
    <?php } else { ?>
        <span style="color:green; font-weight:bold;">Delivered</span>
    <?php } ?>
</td>
<td>
<?php if($row['status']=="Pending"){ ?>
<a href="?deliver=<?= $row['order_id'] ?>" 
   style="background:#28a745; color:white; padding:5px 10px; border-radius:5px; text-decoration:none;">
   Mark Delivered
</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>

</div>

<div class="card" style="width:90%; margin-top:30px;">

<h2>🍕 Food Management</h2>
<div style="text-align:right; margin-bottom:15px;">
    <a href="add_food.php" 
       style="background:linear-gradient(to right,#ff3f6c,#fc8019);
              color:white;
              padding:10px 15px;
              border-radius:8px;
              text-decoration:none;
              font-weight:600;">
        + Add New Food
    </a>
</div>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php while($food = $foods->fetch_assoc()) { ?>
<tr>
<td><?= $food['food_id'] ?></td>
<td><?= $food['food_name'] ?></td>
<td>₹<?= $food['price'] ?></td>
<td>
<a href="edit_food.php?id=<?= $food['food_id'] ?>" 
   style="background:#007bff; color:white; padding:5px 10px; border-radius:5px; text-decoration:none;">
   Edit
</a>

<a href="?delete_food=<?= $food['food_id'] ?>" 
   style="background:#dc3545; color:white; padding:5px 10px; border-radius:5px; text-decoration:none;">
   Delete
</a>
</td>
</tr>
<?php } ?>
</table>

</div>

</body>
</html>