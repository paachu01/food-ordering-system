<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$id = $_GET['id'];

// Fetch food details
$result = $conn->query("SELECT * FROM Food WHERE food_id=$id");
$food = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE Food SET food_name=?, price=? WHERE food_id=?");
    $stmt->bind_param("sdi", $name, $price, $id);
    $stmt->execute();

    header("Location: admin_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Food - FoodieHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    👑 Admin Panel - FoodieHub
    <div>
        <a href="admin_dashboard.php">Back</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="card">
    <h2>Edit Food Item</h2>

    <form method="POST">

        Food Name:
        <input type="text" name="name" value="<?= $food['food_name'] ?>" required>

        Price:
        <input type="number" name="price" value="<?= $food['price'] ?>" required>

        <button type="submit" name="update">Update Food</button>

    </form>
</div>

</body>
</html>