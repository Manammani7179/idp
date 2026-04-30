<?php
session_start();
session_destroy();
header("Location: login form.php"); // Redirect to login page after logout
exit();
?>
