<?php
require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];

$stmt = $conn->prepare("
    SELECT p.*, u.name, u.email, u.phone, u.gender, u.date_of_birth, c.name AS caregiver_name, c.phone AS caregiver_phone
    FROM patients p
    INNER JOIN users u ON p.user_id = u.user_id
    LEFT JOIN users c ON p.caregiver_user_id = c.user_id
    WHERE p.user_id=?
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

if (!$patient || $patient['patient_approval_status'] !== 'approved') {
    header("Location: pending_approval.php");
    exit;
}

$page_title = "Profile";
include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-header">
        <div class="mobile-header-top">
            <div>
                <small>My Account</small>
                <h4 class="fw-bold mb-0">Profile</h4>
            </div>
            <img src="assets/img/logo.png" alt="DiaSafe">
        </div>
    </div>

    <div class="mobile-content">
        <div class="info-card text-center">
            <div class="profile-avatar">
                <i class="bi bi-person-heart"></i>
            </div>
            <h4 class="fw-bold mb-1"><?= htmlspecialchars($patient['name']) ?></h4>
            <p class="text-muted mb-0"><?= htmlspecialchars($patient['email']) ?></p>
            <span class="badge bg-success mt-2">Approved Patient</span>
        </div>

        <div class="info-card">
            <h6 class="fw-bold mb-3">Personal Information</h6>
            <p><strong>Phone:</strong> <?= htmlspecialchars($patient['phone'] ?? '-') ?></p>
            <p><strong>Gender:</strong> <?= htmlspecialchars($patient['gender'] ?? '-') ?></p>
            <p><strong>Date of Birth:</strong> <?= htmlspecialchars($patient['date_of_birth'] ?? '-') ?></p>
            <p><strong>Age:</strong> <?= htmlspecialchars($patient['age'] ?? '-') ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($patient['address'] ?? '-') ?></p>
        </div>

        <div class="info-card">
            <h6 class="fw-bold mb-3">Caregiver</h6>
            <p><strong>Name:</strong> <?= htmlspecialchars($patient['caregiver_name'] ?? '-') ?></p>
            <p class="mb-0"><strong>Phone:</strong> <?= htmlspecialchars($patient['caregiver_phone'] ?? '-') ?></p>
        </div>

        <div class="info-card">
            <h6 class="fw-bold mb-3">Medical Information</h6>
            <p class="text-muted mb-0"><?= nl2br(htmlspecialchars($patient['medical_info'] ?? 'No medical information added.')) ?></p>
        </div>

        <div class="info-card">
            <h6 class="fw-bold mb-3">Emergency Contact</h6>
            <p><strong>Name:</strong> <?= htmlspecialchars($patient['emergency_contact_name'] ?? '-') ?></p>
            <p class="mb-0"><strong>Phone:</strong> <?= htmlspecialchars($patient['emergency_contact_phone'] ?? '-') ?></p>
        </div>

        <a href="logout.php" onclick="return confirmAction('Are you sure you want to logout?')" class="btn btn-outline-danger w-100 rounded-pill py-3 fw-bold">
            Logout
        </a>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
