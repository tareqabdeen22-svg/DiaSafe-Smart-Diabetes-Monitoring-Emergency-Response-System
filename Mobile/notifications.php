<?php
require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];

$stmt = $conn->prepare("
    SELECT *
    FROM notifications
    WHERE user_id=?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$notifications = $stmt->get_result();

$update = $conn->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?");
$update->bind_param("i", $user_id);
$update->execute();

$page_title = "Notifications";
include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-header">
        <div class="mobile-header-top">
            <div>
                <small>DiaSafe Updates</small>
                <h4 class="fw-bold mb-0">Notifications</h4>
            </div>
            <img src="assets/img/logo.png" alt="DiaSafe">
        </div>
    </div>

    <div class="mobile-content">
        <?php if ($notifications->num_rows == 0): ?>
            <div class="info-card text-center">
                <i class="bi bi-bell" style="font-size:45px;color:#0f766e;"></i>
                <h5 class="fw-bold mt-3">No notifications</h5>
                <p class="text-muted">Your notifications will appear here.</p>
            </div>
        <?php endif; ?>

        <?php while ($row = $notifications->fetch_assoc()): ?>
            <div class="alert-item">
                <span class="badge bg-<?= $row['type'] == 'danger' ? 'danger' : ($row['type'] == 'warning' ? 'warning text-dark' : 'info') ?>">
                    <?= htmlspecialchars($row['type']) ?>
                </span>

                <h6 class="fw-bold mt-2 mb-1"><?= htmlspecialchars($row['title']) ?></h6>
                <p class="text-muted small mb-1"><?= htmlspecialchars($row['message']) ?></p>
                <small class="text-muted"><?= htmlspecialchars($row['created_at']) ?></small>
            </div>
        <?php endwhile; ?>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
