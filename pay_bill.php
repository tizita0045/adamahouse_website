<?php
include("db.php");
$house_id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM listings WHERE id=$house_id");
$house = mysqli_fetch_assoc($result);

$commission = $house['price'] * 0.05;
?>

<h2>Payment for Removing Listing</h2>
<p>🏠 House: <?= $house['title'] ?> <br>
💵 Price: <?= $house['price'] ?> ETB<br>
💳 5% Commission: <b><?= $commission ?> ETB</b></p>

<form method="POST" action="chapa/initiate_payment.php">
  <input type="hidden" name="amount" value="<?= $commission ?>">
  <input type="hidden" name="house_id" value="<?= $house_id ?>">
  <button type="submit">Pay with Chapa</button>
</form>
