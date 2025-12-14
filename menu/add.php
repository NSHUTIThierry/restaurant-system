<?php
session_start();
require '../config/db.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $category = trim($_POST['category']);

    if ($name && $price && $category) {
        $stmt = $pdo->prepare(
            "INSERT INTO menu_items (name, price, category)
             VALUES (:n, :p, :c)"
        );
        $stmt->execute([
            ':n' => $name,
            ':p' => $price,
            ':c' => $category
        ]);
        $msg = "Menu item added";
    } else {
        $msg = "All fields required";
    }
}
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
    <h2>Add Menu Item</h2>
<form method="POST">
<input type="text" name="name" placeholder="Food name"><br>
<input type="number" name="price" placeholder="Price"><br>
<input type="number" name="category" placeholder="Category"><br>
<button>Add</button>
</form>
<p><?= $msg ?></p>
<div class="dash">
    <a href="list.php">Back</a>
</div>
</body>
</html>
