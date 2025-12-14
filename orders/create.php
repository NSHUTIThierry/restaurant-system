<?php
session_start();
require '../config/db.php';

$message = "";

/* Fetch menu items */
$items = $pdo->query("SELECT * FROM menu_items")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $customer = trim($_POST['customer']);

    if (empty($customer) || empty($_POST['items'])) {
        $message = "Select at least one item and enter customer name";
    } else {
        try {
            $pdo->beginTransaction();

            // Insert order
            $stmt = $pdo->prepare("INSERT INTO orders (customer_name) VALUES (:customer)");
            $stmt->execute([':customer' => $customer]);
            $order_id = $pdo->lastInsertId();

            // Insert selected items
            foreach ($_POST['items'] as $item_id) {
                $qty = $_POST['qty'][$item_id];

                if ($qty > 0) {
                    $stmt = $pdo->prepare(
                        "INSERT INTO order_items (order_id, menu_item_id, quantity)
                         VALUES (:order_id, :menu_item_id, :qty)"
                    );
                    $stmt->execute([
                        ':order_id' => $order_id,
                        ':menu_item_id' => $item_id,
                        ':qty' => $qty
                    ]);
                }
            }

            $pdo->commit();
            $message = "Order saved successfully";

        } catch (PDOException $e) {
            $pdo->rollBack();
            $message = "Error saving order: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Order</title>
    <link rel="stylesheet" href="../style.css">

</head>
<body>
<h2>Create Order</h2>

<form method="POST">
Customer Name:<br>
<input type="text" name="customer" required><br><br>

<table border="1">
<tr>
    <th>Select</th>
    <th>Item Name</th>
    <th>Price</th>
    <th>Quantity</th>
</tr>

<?php foreach ($items as $item): ?>
<tr>
    <td><input type="checkbox" name="items[]" value="<?= $item['id'] ?>"></td>
    <td><?= htmlspecialchars($item['name']) ?></td>
    <td><?= $item['price'] ?></td>
    <td><input type="number" name="qty[<?= $item['id'] ?>]" value="1" min="1"></td>
</tr>
<?php endforeach; ?>

</table><br>

<button type="submit">Save Order</button>
</form>

<p style="color:red;"><?= $message ?></p>
<div class="dash">
    <a href="../root/dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
