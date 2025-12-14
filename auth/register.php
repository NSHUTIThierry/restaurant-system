<?php


require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password)
         VALUES (:u, :e, :p)"
    );
    $stmt->execute([
        ':u' => $username,
        ':e' => $email,
        ':p' => $password
    ]);

    echo "User created. <a href='login.php'>Login</a>";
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
    <h2>Register Form</h2>
    <form method="POST">
  <input type="text" name="username" placeholder="Username" required><br><br>

  <input type="text" name="email" placeholder="Email"required><br><br>
  <input name="password" type="password" placeholder="Password" required><br><br>
  <button>Create</button>
</form>
</body>
</html>
