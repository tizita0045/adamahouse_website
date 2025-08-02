
<?php
// register.php
$conn = new mysqli("localhost", "root", "", "adamahouse");
if ($conn->connect_error) die("Connection failed.");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = $_POST['role'];

  $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $full_name, $email, $password, $role);
  if ($stmt->execute()) {
    echo "Registration successful. <a href='login.html'>Login here</a>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>