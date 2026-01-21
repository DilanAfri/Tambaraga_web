<?php
require_once 'config.php';

// Check if customer or admin
$is_customer = isset($_SESSION['customer_id']);

// Destroy all session data
session_destroy();

// Redirect based on user type
if ($is_customer) {
    header("Location: index.php");
} else {
    header("Location: login.php");
}
exit();
?>