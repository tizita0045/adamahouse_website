<?php
// login.php
session_start();
$conn = new mysqli("localhost", "root", "", "adamahouse");
if ($conn->connect_error) die("Connection failed.");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT id, role, password FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $role, $hash);
    $stmt->fetch();
    if (password_verify($password, $hash)) {
      $_SESSION['user_id'] = $id;
      $_SESSION['role'] = $role;
      header("Location: landlord_dashboard.html");
      exit();
    } else {
      echo "Invalid credentials.";
    }
  } else {
    echo "User not found.";
  }
}
?>