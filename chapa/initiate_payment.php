<?php
session_start();
require '../db_config.php';

if (!isset($_GET['property_id']) || !is_numeric($_GET['property_id'])) {
    die("Invalid property ID.");
}

$propertyId = $_GET['property_id'];

// Fetch property info
$query = "SELECT title, price FROM properties WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $propertyId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Property not found.");
}

$row = $result->fetch_assoc();
$price = $row['price'];
$commission = round($price * 0.05, 2);
$title = $row['title'];
?>

<h2>Remove Listing: <?= htmlspecialchars($title) ?></h2>
<p><strong>House Price:</strong> <?= $price ?> ETB</p>
<p><strong>5% Commission to Pay:</strong> <?= $commission ?> ETB</p>

<!-- Simulated Chapa Payment -->
<a href="payment_success.php?property_id=<?= $propertyId ?>&amount=<?= $commission ?>">Pay Now via Chapa</a>
