<?php
session_start();

// Check login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
</head>
<body style="font-family: Arial; padding: 30px;">
  <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
  <p>You are now logged in.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
