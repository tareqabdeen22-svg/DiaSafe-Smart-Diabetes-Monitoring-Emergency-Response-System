<?php
$page_title = "Diet Plan";
require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];

$q = $conn->prepare("SELECT patient_id FROM patients WHERE user_id=? LIMIT 1");
$q->bind_param("i", $user_id);
$q->execute();
$patient = $q->get_result()->fetch_assoc();

if (!$patient) {
    header("Location: pending_approval.php");
    exit;
}

$patient_id = (int)$patient['patient_id'];

$plans = $conn->prepare("
    SELECT dp.*, u.name doctor_name
    FROM diet_plans dp
    LEFT JOIN users u ON dp.doctor_id = u.user_id
    WHERE dp.patient_id=?
    ORDER BY dp.created_at DESC
");
$plans->bind_param("i", $patient_id);
$plans->execute();
$res = $plans->get_result();

include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-card">
        <h4><i class="bi bi-egg-fried"></i> Diet Plan</h4>

        <?php if ($res->num_rows == 0): ?>
            <div class="alert alert-info">
                No diet plan yet. Your doctor can add one from the doctor panel.
            </div>
        <?php endif; ?>

        <?php while ($p = $res->fetch_assoc()): ?>
            <div class="mini-card mb-3">
                <h5><?= htmlspecialchars($p['title']) ?></h5>
                <small>By <?= htmlspecialchars($p['doctor_name'] ?? 'Doctor') ?> - <?= htmlspecialchars($p['created_at']) ?></small>
                <hr>
                <b>Breakfast:</b><p><?= nl2br(htmlspecialchars($p['breakfast'] ?? '-')) ?></p>
                <b>Lunch:</b><p><?= nl2br(htmlspecialchars($p['lunch'] ?? '-')) ?></p>
                <b>Dinner:</b><p><?= nl2br(htmlspecialchars($p['dinner'] ?? '-')) ?></p>
                <b>Snacks:</b><p><?= nl2br(htmlspecialchars($p['snacks'] ?? '-')) ?></p>
                <?php if (!empty($p['notes'])): ?>
                    <div class="alert alert-warning">
                        <b>Notes:</b><br><?= nl2br(htmlspecialchars($p['notes'])) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
