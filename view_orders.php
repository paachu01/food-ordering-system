<?php
require_once 'db.php';

$result = $conn->query("
SELECT 
  c.name AS customer_name,
  f.name AS food_name,
  f.price,
  od.quantity,
  (f.price * od.quantity) AS total_amount,
  o.order_date
FROM Orders o
JOIN Customer c ON o.customer_id = c.customer_id
JOIN OrderDetails od ON o.order_id = od.order_id
JOIN FoodItem f ON od.food_id = f.food_id
ORDER BY o.order_id DESC
");
?>

<h2>All Orders</h2>

<table border="1" cellpadding="8">
<tr>
  <th>Customer</th>
  <th>Food</th>
  <th>Price</th>
  <th>Qty</th>
  <th>Total</th>
  <th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?php echo $row['customer_name']; ?></td>
  <td><?php echo $row['food_name']; ?></td>
  <td>₹<?php echo $row['price']; ?></td>
  <td><?php echo $row['quantity']; ?></td>
  <td>₹<?php echo $row['total_amount']; ?></td>
  <td><?php echo $row['order_date']; ?></td>
</tr>
<?php } ?>
</table>
