<?php
session_start();
require 'database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = sha1($_POST["password"]);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ? AND user_type = 'customer'");
    $stmt->execute([$username, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_type"] = "customer";
        header("Location: database/dashboard.php");
        exit;
    } else {
        echo "Invalid login!";
    }
}
?>

<form method="POST">
  <h2>Customer Login</h2>
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
</form>
