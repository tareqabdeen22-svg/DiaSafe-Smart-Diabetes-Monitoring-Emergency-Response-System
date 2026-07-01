<?php
$page_title = "Welcome";
include 'includes/mobile_header.php';
?>

<div class="splash-screen">
    <div>
        <img src="assets/img/logo.png" class="splash-logo" alt="DiaSafe Logo">

        <h1 class="splash-title">DiaSafe</h1>

        <p class="splash-text">
            Smart Diabetes Monitoring & Emergency Response System
        </p>

        <a href="login.php" class="btn btn-light w-100 rounded-pill py-3 fw-bold mb-3">
            Login
        </a>

        <a href="signup.php" class="btn btn-outline-light w-100 rounded-pill py-3 fw-bold">
            Create Patient Account
        </a>
    </div>
</div>

<?php include 'includes/mobile_footer.php'; ?>
