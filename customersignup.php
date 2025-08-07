<?php
session_start();
require 'database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = sha1($_POST["password"]);

    $stmt = $pdo->prepare("INSERT INTO users (username, password, user_type) VALUES (?, ?, 'customer')");
    $stmt->execute([$username, $password]);

    $_SESSION["user_id"] = $pdo->lastInsertId();
    $_SESSION["user_type"] = 'customer';
    header("Location: database/dashboard.php");
    exit;
}
?>

<form method="POST">
  <h2>Customer Signup</h2>
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Sign Up</button>
</form>
