 <?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Foodi Hub - Payment</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="navbar">
    🍔 Foodi Hub
</div>

<div class="card">
    <h2>Payment</h2>

    <p>Select Payment Method:</p>

    <form action="success.php" method="POST">
        <select name="payment_method" required>
            <option value="UPI">UPI</option>
            <option value="Card">Credit/Debit Card</option>
            <option value="Cash">Cash on Delivery</option>
        </select>

        <button type="submit">Pay Now</button>
    </form>
</div>

</body>
</html>
