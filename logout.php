<?php
session_start();

// Destroy session
session_unset();
session_destroy();

// Remove cookie if exists
if (isset($_COOKIE['remembered_user'])) {
    setcookie('remembered_user', '', time() - 3600, "/");
}

header("Location: index.php");
exit();
?>
