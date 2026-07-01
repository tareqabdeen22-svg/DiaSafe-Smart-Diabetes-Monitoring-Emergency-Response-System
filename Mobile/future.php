<?php
$page_title = "Future Features";
require_once 'includes/mobile_auth.php';
include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-card">
        <h4><i class="bi bi-stars"></i> Future Features</h4>

        <div class="mini-card mb-3">
            <h5><i class="bi bi-camera"></i> AI Image Analysis</h5>
            <p>The image upload box will be upgraded with AI to analyze attached medical pictures and support early warning suggestions.</p>
        </div>

        <div class="mini-card mb-3">
            <h5><i class="bi bi-megaphone"></i> Doctor Health Posts</h5>
            <p>Doctors will be able to publish short health posts and tips for patients, similar to tweets, inside the application.</p>
        </div>

        <div class="mini-card">
            <h5><i class="bi bi-robot"></i> Smart Recommendations</h5>
            <p>The system will later generate smarter diet, water, exercise, and doctor-review recommendations based on glucose trends.</p>
        </div>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
