<?php
$page_title = "Health Messages";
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

if (isset($_GET['read'])) {
    $mid = (int)$_GET['read'];
    $up = $conn->prepare("UPDATE patient_messages SET is_read=1 WHERE message_id=? AND patient_id=?");
    $up->bind_param("ii", $mid, $patient_id);
    $up->execute();

    header("Location: messages.php");
    exit;
}

$res = $conn->prepare("SELECT * FROM patient_messages WHERE patient_id=? ORDER BY created_at DESC");
$res->bind_param("i", $patient_id);
$res->execute();
$messages = $res->get_result();

$rem = $conn->prepare("
    SELECT *
    FROM app_reminders
    WHERE patient_id=? AND is_active=1
    ORDER BY reminder_time
");
$rem->bind_param("i", $patient_id);
$rem->execute();
$reminders = $rem->get_result();

include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-card">
        <h4><i class="bi bi-envelope-heart"></i> Health Messages</h4>

        <h5>Regular reminders</h5>

        <?php if ($reminders->num_rows === 0): ?>
            <div class="alert alert-info">No active reminders yet.</div>
        <?php endif; ?>

        <?php while ($r = $reminders->fetch_assoc()): ?>
            <div class="mini-card mb-2">
                <b><?= htmlspecialchars($r['title']) ?></b><br>
                <small><?= htmlspecialchars($r['reminder_time']) ?> - <?= htmlspecialchars($r['frequency']) ?></small>
                <p><?= htmlspecialchars($r['message']) ?></p>
            </div>
        <?php endwhile; ?>

        <hr>

        <h5>Doctor/System Messages</h5>

        <?php if ($messages->num_rows == 0): ?>
            <div class="alert alert-info">No extra messages yet.</div>
        <?php endif; ?>

        <?php while ($m = $messages->fetch_assoc()): ?>
            <div class="mini-card mb-2 <?= $m['is_read'] ? '' : 'border border-warning' ?>">
                <b><?= htmlspecialchars($m['title']) ?></b><br>
                <small><?= htmlspecialchars($m['created_at']) ?></small>
                <p><?= htmlspecialchars($m['message']) ?></p>

                <?php if (!$m['is_read']): ?>
                    <a class="btn btn-sm btn-outline-primary" href="?read=<?= htmlspecialchars($m['message_id']) ?>">
                        Mark as Read
                    </a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
