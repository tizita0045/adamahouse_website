<?php
include("db.php");
session_start();
$_SESSION['user_id'] = 2; // TEMP ID for tenant
$tenant_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM applications WHERE tenant_id=$tenant_id");
?>
