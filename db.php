<?php
$host = "localhost";       // Or your server IP
$user = "root";            // Default XAMPP username
$password = "";            // No password in XAMPP
$dbname = "adamahouse";  // Change this to match your database name

$conn = mysqli_connect($host, $user, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
