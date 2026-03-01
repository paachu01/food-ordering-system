<?php
session_start();
require_once 'db.php';

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    // Check if customer already exists
    $check = $conn->prepare("SELECT * FROM Customer WHERE name=?");
    $check->bind_param("s", $name);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "Username already exists!";
    } else {

        $stmt = $conn->prepare("INSERT INTO Customer (name, phone, address, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $phone, $address, $password);
        $stmt->execute();

        $_SESSION['customer_id'] = $stmt->insert_id;
        $_SESSION['customer_name'] = $name;

        header("Location: place_order.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>FoodieHub - Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    🍔 FoodieHub
</div>

<div class="card">
    <h2>Create Account</h2>

    <?php if(isset($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        Name:
        <input type="text" name="name" required>

        Phone:
        <input type="text" name="phone" required>

        Address:
        <input type="text" name="address" required>

        Password:
        <input type="password" name="password" required>

        <button type="submit" name="register">Sign Up</button>
    </form>

    <p style="text-align:center; margin-top:10px;">
        Already have an account? 
        <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>