<?php
session_start();
require '../config/db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id=:id");
$stmt->execute([':id'=>$id]);
$item = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $stmt = $pdo->prepare(
        "UPDATE menu_items
         SET name=:n, price=:p, category=:c
         WHERE id=:id"
    );
    $stmt->execute([
        ':n'=>$_POST['name'],
        ':p'=>$_POST['price'],
        ':c'=>$_POST['category'],
        ':id'=>$id
    ]);
    header("Location: list.php");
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
    <form method="POST">
<input type="text" name="name" value="<?= $item['name'] ?>"><br>
<input type="number" name="price" value="<?= $item['price'] ?>"><br>
<input type="number" name="category" value="<?= $item['category'] ?>"><br>
<button>Update</button>
</form>
</body>
</html>

