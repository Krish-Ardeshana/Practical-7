<?php
session_start();
include 'config.php';

// Sanitize inputs
function sanitize($data) {
  return htmlspecialchars(stripslashes(trim($data)));
}

$username = sanitize($_POST['username']);
$password = sanitize($_POST['password']);
$remember = isset($_POST['remember']);

// Check credentials
if (array_key_exists($username, $users) && $users[$username] === $password) {
    $_SESSION['username'] = $username;

    // Set cookie if Remember Me checked
    if ($remember) {
        setcookie('remembered_user', $username, time() + (86400 * 7), "/"); // 7 days
    }

    header("Location: dashboard.php");
    exit();
} else {
    echo "<script>alert('Invalid username or password');window.location.href='index.php';</script>";
    exit();
}
?>
