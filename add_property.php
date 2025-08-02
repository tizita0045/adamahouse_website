<?php
include("db.php");
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'landlord') {
    echo "Only registered landlords can add listings.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $landlord_id = $_SESSION['user_id']; // Assuming session is working

    // Handle file upload
    $target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["image"]["name"]);
move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
$image_path = $target_file;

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

    $image_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        }
    }

    $query = "INSERT INTO listings (title, description, price, image, landlord_id)
              VALUES ('$title', '$description', '$price', '$image_path', '$landlord_id')";

    if (mysqli_query($conn, $query)) {
        echo "Property added successfully.";
        header("Location: landlord_dashboard.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <label>Title:</label><br>
    <input type="text" name="title" required><br>
    <label>Description:</label><br>
    <textarea name="description" required></textarea><br>
    <label>Price:</label><br>
    <input type="number" name="price" required><br>
    <label>Image:</label><br>
    <input type="file" name="image" accept="image/*" required><br><br>
    <input type="submit" value="Add Property">
</form>
