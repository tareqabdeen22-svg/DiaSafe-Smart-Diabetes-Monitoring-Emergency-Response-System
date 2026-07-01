<?php
require_once 'includes/mobile_auth.php';
$page_title = "Patient Guides";
include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-header">
        <div class="mobile-header-top">
            <div>
                <small>Instructions</small>
                <h4 class="fw-bold mb-0">Patient Guides</h4>
            </div>
            <img src="assets/img/logo.png" alt="DiaSafe">
        </div>

        <p class="mt-3 mb-0">Simple instructions to help you use DiaSafe safely.</p>
    </div>

    <div class="mobile-content">
        <div class="guide-item">
            <h6 class="fw-bold"><i class="bi bi-phone me-1"></i> 1. How to Use DiaSafe</h6>
            <p class="text-muted small mb-0">Login to your account, check your dashboard, add your glucose readings regularly, and follow alerts shown by the system.</p>
        </div>

        <div class="guide-item">
            <h6 class="fw-bold"><i class="bi bi-droplet-half me-1"></i> 2. How to Add Glucose Readings</h6>
            <p class="text-muted small mb-0">Open the readings page, press Add New Reading, enter the glucose value in mg/dL, select the reading type, and save it.</p>
        </div>

        <div class="guide-item">
            <h6 class="fw-bold"><i class="bi bi-exclamation-triangle me-1"></i> 3. When Glucose Is Dangerous</h6>
            <p class="text-muted small mb-0">A reading below 70 mg/dL may indicate low glucose. A reading above 180 mg/dL may indicate high glucose. Always follow your doctor’s instructions.</p>
        </div>

        <div class="guide-item">
            <h6 class="fw-bold"><i class="bi bi-hospital me-1"></i> 4. Emergency Cases</h6>
            <p class="text-muted small mb-0">If you feel dizzy, confused, very weak, or your glucose level is very abnormal, contact your doctor, caregiver, or emergency service immediately.</p>
        </div>

        <div class="guide-item">
            <h6 class="fw-bold"><i class="bi bi-capsule me-1"></i> 5. Medication Reminder Instructions</h6>
            <p class="text-muted small mb-0">Take your medication only as prescribed by your doctor. Do not change doses based only on the app without medical advice.</p>
        </div>

        <div class="guide-item">
            <h6 class="fw-bold"><i class="bi bi-people me-1"></i> 6. Caregiver Emergency Contact</h6>
            <p class="text-muted small mb-0">Make sure your emergency contact information is correct so your caregiver can be contacted if help is needed.</p>
        </div>

        <div class="guide-item">
            <h6 class="fw-bold"><i class="bi bi-person-badge me-1"></i> 7. Doctor Follow-up</h6>
            <p class="text-muted small mb-0">Share your readings with your doctor during visits. The readings help your doctor understand your glucose trends.</p>
        </div>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
