<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../style.css">

</head>
<body>
<h2>Restaurant Dashboard</h2>

<ul>
  <li><a href="../menu/list.php">Manage Menu</a></li>
  <li><a href="../orders/create.php">Create Order</a></li>
  <li><a href="../orders/view.php">View Orders</a></li>  
  <li><a href="../auth/register.php">Register</a></li>
  <li><a href="../auth/login.php">Login</a></li>
  <li><a href="../auth/logout.php">Logout</a></li>

</ul>

</body>
</html>
