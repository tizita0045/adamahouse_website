<?php
include("db.php");
session_start();
$landlord_id = $_SESSION['user_id'];

$title = $_POST['title'];
$location = $_POST['location'];
$price = $_POST['price'];
$desc = $_POST['description'];

// Handle image upload
$target_dir = "uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}
$target_file = $target_dir . basename($_FILES["image"]["name"]);

if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
    $image_path = $target_file;
} else {
    echo "Failed to upload image.";
}

$target_dir = "../uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}
$image_name = basename($_FILES["image"]["name"]);
$target_file = $target_dir . $image_name;
move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

// Save record
mysqli_query($conn, "INSERT INTO listings (title, location, price, description, image, landlord_id)
VALUES ('$title', '$location', '$price', '$desc', '$image_name', $landlord_id)");

header("Location: ../landlord_dashboard.php");
?>
