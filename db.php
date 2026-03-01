<?php
$conn = new mysqli("localhost", "root", "", "fooddb",3307);

if ($conn->connect_error) {
  die("Connection failed");
}
?>
