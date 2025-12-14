<?php
session_start();
require '../config/db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: view.php");
    exit;
}

$order_id = $_GET['id'];
$message = "";

/* Fetch order info */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id=:id");
$stmt->execute([':id' => $order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    die("Order not found");
}

/* Fetch all menu items */
$menu_items = $pdo->query("SELECT * FROM menu_items")->fetchAll(PDO::FETCH_ASSOC);

/* Fetch order items */
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id=:id");
$stmt->execute([':id' => $order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
$order_items_assoc = [];
foreach ($order_items as $oi) {
    $order_items_assoc[$oi['menu_item_id']] = $oi['quantity'];
}

/* Handle update */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer = trim($_POST['customer']);

    if (empty($customer) || empty($_POST['items'])) {
        $message = "Select at least one item and enter customer name";
    } else {
        try {
            $pdo->beginTransaction();

            /* Update customer name */
            $stmt = $pdo->prepare("UPDATE orders SET customer_name=:customer WHERE id=:id");
            $stmt->execute([':customer'=>$customer, ':id'=>$order_id]);

            /* Remove old order items */
            $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id=:id");
            $stmt->execute([':id'=>$order_id]);

            /* Insert updated items */
            foreach ($_POST['items'] as $item_id) {
                $qty = $_POST['qty'][$item_id];
                if ($qty > 0) {
                    $stmt = $pdo->prepare(
                        "INSERT INTO order_items (order_id, menu_item_id, quantity)
                         VALUES (:order_id, :menu_item_id, :qty)"
                    );
                    $stmt->execute([
                        ':order_id'=>$order_id,
                        ':menu_item_id'=>$item_id,
                        ':qty'=>$qty
                    ]);
                }
            }

            $pdo->commit();
            $message = "Order updated successfully";

        } catch (PDOException $e) {
            $pdo->rollBack();
            $message = "Error updating order: ".$e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Order</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Edit Order</h2>

<form method="POST">
Customer Name:<br>
<input type="text" name="customer" value="<?= htmlspecialchars($order['customer_name']) ?>" required><br><br>

<table border="1">
<tr>
<th>Select</th>
<th>Item</th>
<th>Price</th>
<th>Quantity</th>
</tr>

<?php foreach($menu_items as $item): ?>
<tr>
<td>
<input type="checkbox" name="items[]" value="<?= $item['id'] ?>" 
<?= isset($order_items_assoc[$item['id']]) ? "checked" : "" ?>>
</td>
<td><?= htmlspecialchars($item['name']) ?></td>
<td><?= $item['price'] ?></td>
<td>
<input type="number" name="qty[<?= $item['id'] ?>]" value="<?= isset($order_items_assoc[$item['id']]) ? $order_items_assoc[$item['id']] : 1 ?>" min="1">
</td>
</tr>
<?php endforeach; ?>

</table><br>

<button type="submit">Update Order</button>
</form>

<p style="color:red;"><?= $message ?></p>
<a href="view.php">Back to Orders</a>

</body>
</html>
