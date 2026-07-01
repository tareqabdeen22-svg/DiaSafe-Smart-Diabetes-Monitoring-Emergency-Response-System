<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['mobile_user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['mobile_user_id'];

$stmt = $conn->prepare("
    SELECT patient_approval_status, approval_notes
    FROM patients
    WHERE user_id=?
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();

if ($patient && $patient['patient_approval_status'] === 'approved') {
    header("Location: dashboard.php");
    exit;
}

$page_title = "Waiting Approval";
include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="pending-box">
        <div class="pending-card w-100">
            <div class="pending-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>

            <h3 class="fw-bold mb-2">Waiting for Approval</h3>

            <p class="text-muted mb-4">
                Your account has been submitted successfully. The administrator will review your ID picture and medical report before activating your account.
            </p>

            <?php if ($patient && $patient['patient_approval_status'] === 'rejected'): ?>
                <div class="alert alert-danger">
                    Your account was rejected.
                    <?php if (!empty($patient['approval_notes'])): ?>
                        <br>
                        <strong>Reason:</strong> <?= htmlspecialchars($patient['approval_notes']) ?>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">Status: Pending Review</div>
            <?php endif; ?>

            <a href="login.php" class="btn btn-mobile mb-3">Check Again</a>
            <a href="logout.php" class="btn btn-outline-mobile">Logout</a>
        </div>
    </div>
</div>

<?php include 'includes/mobile_footer.php'; ?>
