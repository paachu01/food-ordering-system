<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role == "customer") {

        $stmt = $conn->prepare("SELECT * FROM Customer WHERE name=? AND password=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $_SESSION['customer_id'] = $row['customer_id'];
            $_SESSION['customer_name'] = $row['name'];
            header("Location: place_order.php");
            exit;
        }

    } else {

        $stmt = $conn->prepare("SELECT * FROM Admin WHERE username=? AND password=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $_SESSION['admin'] = $username;
            header("Location: admin_dashboard.php");
            exit;
        }
    }

    $error = "Invalid Login!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>FoodieHub - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    🍔 FoodieHub
</div>

<div class="card">
    <h2>Login</h2>

    <?php if(isset($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">

        Username:
        <input type="text" name="username" required>

        Password:
        <input type="password" name="password" required>

        Login As:
        <select name="role">
            <option value="customer">Customer</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Login</button>

    </form>

    <p style="text-align:center; margin-top:10px;">
        New customer? <a href="signup.php">Sign Up Here</a>
    </p>
</div>

</body>
</html>