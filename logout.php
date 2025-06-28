<?php
session_start();
session_destroy(); // Clear session data
header("Location: login.php"); // Redirect to login page
?>
