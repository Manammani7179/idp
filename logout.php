<?php
session_start();
session_destroy();
header("Location: login form.php"); // Redirect to home page after logout
exit();
?>
