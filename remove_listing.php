<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'landlord') {
    die("Unauthorized.");
}

$propertyId = $_GET['id'];

// Example: Check if payment is marked as completed
$query = "SELECT paid FROM properties WHERE id = ? AND landlord_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $propertyId, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Property not found.");
}

$row = $result->fetch_assoc();
if ($row['paid'] != 1) {
    die("You must pay the 5% commission before removing.");
}

// Delete if paid
$deleteQuery = "DELETE FROM properties WHERE id = ?";
$stmt = $conn->prepare($deleteQuery);
$stmt->bind_param("i", $propertyId);
$stmt->execute();

echo "Listing removed successfully.";
?>
