<?php
include("db.php");
session_start();

$result = mysqli_query($conn, "SELECT * FROM listings");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Houses</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }
        .property {
            background: #fff;
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }
        .description {
            margin-top: 10px;
        }
        a {
            color: #007BFF;
        }
    </style>
</head>
<body>

<h2>Available Houses for Rent</h2>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="property">
        <img src="<?= htmlspecialchars($row['image']) ?>" alt="House Image"><br>
        <div class="description">
            <p><strong>Price:</strong> <?= htmlspecialchars($row['price']) ?></p>
            <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] == 'tenant' || $_SESSION['role'] == 'landlord')): ?>
                <p><strong>Description:</strong> <?= htmlspecialchars($row['description']) ?></p>
            <?php else: ?>
                <p><a href="login.php">Login</a> or <a href="register.php">Register</a> to view description.</p>
            <?php endif; ?>
        </div>
    </div>
<?php } ?>

</body>
</html>
