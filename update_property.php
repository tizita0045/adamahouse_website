<?php
include("php/db.php");
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM listings WHERE id=$id");
$row = mysqli_fetch_assoc($res);
?>
<?php
include("db.php");

$id = $_POST['id'];
$title = $_POST['title'];
$location = $_POST['location'];
$price = $_POST['price'];
$desc = $_POST['description'];

mysqli_query($conn, "UPDATE listings SET title='$title', location='$location', price=$price, description='$desc' WHERE id=$id");
header("Location: ../landlord_dashboard.php");
?>
