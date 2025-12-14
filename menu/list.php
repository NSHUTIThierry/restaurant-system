<?php
session_start();
require '../config/db.php';

$stmt = $pdo->query("SELECT * FROM menu_items");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style.css">

</head>
<body>
    <h2>Menu List</h2>
<div class="dash1s">
    <a href="add.php">Add New</a>
</div>
<table border="1">
<tr>
<th>Name</th><th>Price</th><th>Category</th><th>Action</th>
</tr>
<?php foreach ($stmt as $row): ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['price'] ?></td>
<td><?= $row['category'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>">Update</a> |
<a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<div class="dash">
    <a href="../root/dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
