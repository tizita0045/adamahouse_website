<?php
include("db.php");
session_start();
$result = mysqli_query($conn, "SELECT * FROM listings");
?>

<h2>Available Houses</h2>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
  <div style="border:1px solid #ccc; padding:10px; margin:10px;">
    <img src="<?= $row['image'] ?>" width="200"><br>
    <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] == 'tenant' || $_SESSION['role'] == 'landlord')): ?>
      <p><strong>Description:</strong> <?= $row['description'] ?></p>
    <?php else: ?>
      <p><a href="login.php">Login</a> or <a href="register.php">Register</a> to view description.</p>
    <?php endif; ?>
    <p><strong>Price:</strong> <?= $row['price'] ?></p>
  </div>
<?php } ?>
