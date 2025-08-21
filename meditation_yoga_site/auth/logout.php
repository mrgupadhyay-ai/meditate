<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only allow logout if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: /meditation_yoga_site/index.php'); 
    exit;
}

// Clear session
$_SESSION = [];
session_destroy();

// Redirect to homepage inside your project folder
header('Location: /meditation_yoga_site/index.php');
exit;
?>
