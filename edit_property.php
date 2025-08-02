<?php
include("db.php");
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'landlord') {
    echo "Only landlords can edit listings.";
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM listings WHERE id=$id AND landlord_id=" . $_SESSION['user_id']);
$row = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    // Handle optional image update
    if ($_FILES['image']['error'] == 0) {
        $target = "uploads/" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target);
        $image_sql = ", image='$target'";
    } else {
        $image_sql = "";
    }

    $sql = "UPDATE listings SET title='$title', description='$desc', price='$price' $image_sql WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: landlord_dashboard.php");
    exit;
}
?>

<form method="POST" enctype="multipart/form-data">
    <label>Title:</label><br>
    <input type="text" name="title" value="<?= $row['title'] ?>" required><br>
    <label>Description:</label><br>
    <textarea name="description" required><?= $row['description'] ?></textarea><br>
    <label>Price:</label><br>
    <input type="number" name="price" value="<?= $row['price'] ?>" required><br>
    <label>Change Image (optional):</label><br>
    <input type="file" name="image"><br><br>
    <input type="submit" value="Update Property">
</form>
