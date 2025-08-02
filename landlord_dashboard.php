<?php
include("db.php");
session_start();

// Simulated login role check (you should handle via login system)
$_SESSION['user_id'] = 1; // TEMP ID for example
$landlord_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM listings WHERE landlord_id=$landlord_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Landlord Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        img {
            max-width: 100px;
        }
        a {
            text-decoration: none;
            color: #007BFF;
        }
    </style>
</head>
<body>

<h2>Your Listed Properties</h2>
<table>
    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Price</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td><?= htmlspecialchars($row['price']) ?></td>
        <td><img src="<?= htmlspecialchars($row['image']) ?>" alt="House Image"></td>
        <td>
            <a href="edit_property.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="remove_listing.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to remove this listing?')">Remove</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
