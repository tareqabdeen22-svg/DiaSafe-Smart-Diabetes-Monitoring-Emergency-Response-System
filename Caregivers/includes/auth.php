<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['caregiver_user_id'])) {
    header('Location: login.php');
    exit;
}
?>