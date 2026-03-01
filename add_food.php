<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("INSERT INTO Food (food_name, price) VALUES (?, ?)");
    $stmt->bind_param("sd", $name, $price);
    $stmt->execute();

    header("Location: admin_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food - FoodieHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    👑 Admin Panel - FoodieHub
    <div>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- Hero Section -->
<div class="hero">
    <h1>🍕 Add New Food Item</h1>
    <p>Manage your delicious menu items</p>
</div>

<!-- Card -->
<div class="card">

    <form method="POST">

        <label>Food Name</label>
        <input type="text" name="name" placeholder="Enter food name" required>

        <label>Price (₹)</label>
        <input type="number" name="price" placeholder="Enter price" required>

        <button type="submit" name="save">Add Food</button>

    </form>

</div>

</body>
</html>