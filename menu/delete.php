<?php
require '../config/db.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM menu_items WHERE id=:id");
$stmt->execute([':id'=>$id]);
header("Location: list.php");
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
    
</body>
</html>