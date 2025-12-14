<?php
session_start();

/* Auto admin access – NO users table */
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

header("Location: dashboard.php");
exit;
?>