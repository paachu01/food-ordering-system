<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'];

$message = "";

// Fetch food items
$foods = $conn->query("SELECT * FROM Food");

// Place order
if (isset($_POST['order'])) {
    $food_id = $_POST['food_id'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO Orders(customer_id, food_id, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $customer_id, $food_id, $quantity);
    $stmt->execute();

   header("Location: payment.php");
exit;

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Foodi Hub - Place Order</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <div class="navbar">
    🍔 Foodi Hub
    <div>
        <a href="customer_orders.php">My Orders</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- Hero -->
<div class="hero">
    <h1>Welcome, <?php echo htmlspecialchars($customer_name); ?> 👋</h1>
    <p>Select your favourite food and order instantly!</p>
</div>

<!-- Order Card -->
<div class="card">
    <h2>Place Your Order</h2>

    <form method="POST">

        Select Food:
        <select name="food_id" required>
            <?php while ($row = $foods->fetch_assoc()) { ?>
                <option value="<?php echo $row['food_id']; ?>">
                    <?php echo $row['food_name']; ?> - ₹<?php echo $row['price']; ?>
                </option>
            <?php } ?>
        </select>

        Quantity:
        <input type="number" name="quantity" min="1" required>

        <button type="submit" name="order">Order Now</button>

    </form>

    <?php if ($message) { ?>
        <div style="color:green; text-align:center; margin-top:10px;">
            <?php echo $message; ?>
        </div>
    <?php } ?>

</div>

</body>
</html>
