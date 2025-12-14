<?php
require '../config/db.php';

/* Fetch orders */
$orders = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC")->fetchAll(PDO::FETCH_ASSOC);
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
    <h2>Orders</h2>
<table border="1">
<tr>
<th>Customer</th>
<th>Order Date</th>
<th>Items and quantity</th>
<th>Action</th>
</tr>

<?php foreach ($orders as $o): ?>
<tr>
<td><?= htmlspecialchars($o['customer_name']) ?></td>
<td><?= $o['order_date'] ?></td>
<td>
<?php
/* Fetch items for this order */
$stmt = $pdo->prepare(
    "SELECT mi.name, oi.quantity 
     FROM order_items oi
     JOIN menu_items mi ON oi.menu_item_id = mi.id
     WHERE oi.order_id = :oid"
);
$stmt->execute([':oid' => $o['id']]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($items as $it) {
    echo htmlspecialchars($it['name']) . " , (" . $it['quantity'] . ")<br>";
}
?>
</td>
<td>
<a href="delete.php?id=<?= $o['id'] ?>">Delete</a>
<a href="edit.php?id=<?= $o['id'] ?>">Update</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<div class="dash">
    <a href="../root/dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>