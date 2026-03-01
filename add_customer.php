<?php include 'db.php'; ?>

<h2>Add Customer</h2>

<form method="POST">
  Name: <input type="text" name="name" required><br><br>
  Phone: <input type="text" name="phone" required><br><br>
  Address: <input type="text" name="address"><br><br>
  <button type="submit" name="save">Add</button>
</form>

<?php
if (isset($_POST['save'])) {
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];

  $conn->query("INSERT INTO Customer(name, phone, address)
                VALUES ('$name', '$phone', '$address')");

  echo "Customer Added Successfully!";
}
?>
