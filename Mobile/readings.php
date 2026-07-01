<?php
require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];

$stmt = $conn->prepare("SELECT patient_id, patient_approval_status FROM patients WHERE user_id=? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

if (!$patient || $patient['patient_approval_status'] !== 'approved') {
    header("Location: pending_approval.php");
    exit;
}

$patient_id = (int)$patient['patient_id'];

$stmt2 = $conn->prepare("
    SELECT *
    FROM glucose_readings
    WHERE patient_id=?
    ORDER BY date_time DESC
");
$stmt2->bind_param("i", $patient_id);
$stmt2->execute();
$readings = $stmt2->get_result();

$page_title = "Readings";
include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-header">
        <div class="mobile-header-top">
            <div>
                <small>Glucose Tracking</small>
                <h4 class="fw-bold mb-0">My Readings</h4>
            </div>
            <img src="assets/img/logo.png" alt="DiaSafe">
        </div>
    </div>

    <div class="mobile-content">
        <a href="add_reading.php" class="btn btn-mobile mb-3">
            <i class="bi bi-plus-circle"></i> Add New Reading
        </a>

        <?php if ($readings->num_rows == 0): ?>
            <div class="info-card text-center">
                <i class="bi bi-droplet-half" style="font-size:45px;color:#0f766e;"></i>
                <h5 class="fw-bold mt-3">No readings yet</h5>
                <p class="text-muted">Start by adding your first glucose reading.</p>
            </div>
        <?php endif; ?>

        <?php while ($row = $readings->fetch_assoc()): ?>
            <?php
                $value = (float)$row['glucose_value'];

                if ($value < 70) {
                    $badge = "Low";
                    $badgeClass = "badge-soft-danger";
                    $icon = "bi-arrow-down-circle";
                } elseif ($value > 180) {
                    $badge = "High";
                    $badgeClass = "badge-soft-warning";
                    $icon = "bi-arrow-up-circle";
                } else {
                    $badge = "Normal";
                    $badgeClass = "badge-soft-success";
                    $icon = "bi-check-circle";
                }
            ?>

            <div class="reading-item">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($row['glucose_value']) ?> mg/dL</h4>

                        <span class="badge <?= $badgeClass ?>"><?= $badge ?></span>

                        <p class="text-muted small mt-2 mb-1"><?= htmlspecialchars($row['reading_type']) ?></p>
                        <p class="text-muted small mb-0"><?= htmlspecialchars($row['date_time']) ?></p>
                    </div>

                    <i class="bi <?= $icon ?>" style="font-size:34px;color:#0f766e;"></i>
                </div>

                <?php if (!empty($row['notes'])): ?>
                    <div class="mt-3 small text-muted"><?= htmlspecialchars($row['notes']) ?></div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
