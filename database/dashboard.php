<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../customerlogin.php");
    exit;
}
?>

<h2>Welcome, User ID: <?php echo $_SESSION["user_id"]; ?></h2>
<p>User Type: <?php echo $_SESSION["user_type"]; ?></p>
<a href="../customerlogin.php">Logout</a>
