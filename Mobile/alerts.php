<?php
$page_title = "Alerts";
require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];

$p = $conn->prepare("SELECT patient_id FROM patients WHERE user_id=? LIMIT 1");
$p->bind_param("i", $user_id);
$p->execute();
$patient = $p->get_result()->fetch_assoc();

if (!$patient) {
    header("Location: pending_approval.php");
    exit;
}

$patient_id = (int)$patient['patient_id'];

if (isset($_GET['ack'])) {
    $aid = (int)$_GET['ack'];
    $up = $conn->prepare("UPDATE alerts SET status='acknowledged' WHERE alert_id=? AND patient_id=?");
    $up->bind_param("ii", $aid, $patient_id);
    $up->execute();
    header('Location: alerts.php');
    exit;
}

/* Extra step: if old pending alerts exist, create doctor-review message once per day */
$old = $conn->prepare("
    SELECT COUNT(*) c
    FROM alerts
    WHERE patient_id=? AND status='pending' AND timestamp < DATE_SUB(NOW(), INTERVAL 30 MINUTE)
");
$old->bind_param("i", $patient_id);
$old->execute();
$old_count = (int)$old->get_result()->fetch_assoc()['c'];

if ($old_count > 0) {
    $exists = $conn->prepare("
        SELECT COUNT(*) c
        FROM patient_messages
        WHERE patient_id=? AND message_type='doctor_review' AND created_at > DATE_SUB(NOW(), INTERVAL 1 DAY)
    ");
    $exists->bind_param("i", $patient_id);
    $exists->execute();

    if ((int)$exists->get_result()->fetch_assoc()['c'] === 0) {
        $title = 'Please review your doctor';
        $message = 'You did not respond to recent alerts. Please review your doctor or caregiver as soon as possible.';
        $ins = $conn->prepare("
            INSERT INTO patient_messages(patient_id,title,message,message_type)
            VALUES(?,?,?,'doctor_review')
        ");
        $ins->bind_param("iss", $patient_id, $title, $message);
        $ins->execute();
    }
}

$res = $conn->prepare("SELECT * FROM alerts WHERE patient_id=? ORDER BY timestamp DESC");
$res->bind_param("i", $patient_id);
$res->execute();
$alerts = $res->get_result();

$hasPending = false;
include 'includes/mobile_header.php';
?>

<div class="mobile-screen alert-dark-screen">
    <div class="mobile-card alert-dark-card">
        <h4><i class="bi bi-bell-fill"></i> Alerts</h4>
        <p class="text-light-emphasis">Urgent alerts appear with sound when the page opens on mobile.</p>

        <?php if ($alerts->num_rows === 0): ?>
            <div class="alert alert-info">No alerts found.</div>
        <?php endif; ?>

        <?php while ($a = $alerts->fetch_assoc()): ?>
            <?php $hasPending = $hasPending || $a['status'] === 'pending'; ?>
            <div class="alert-item-dark mb-3">
                <div>
                    <b><?= htmlspecialchars(strtoupper(str_replace('_', ' ', $a['type']))) ?></b><br>
                    <small><?= htmlspecialchars($a['timestamp']) ?> - <?= htmlspecialchars($a['status']) ?></small>
                    <p><?= htmlspecialchars($a['message']) ?></p>
                </div>

                <?php if ($a['status'] === 'pending'): ?>
                    <a class="btn btn-sm btn-warning" href="?ack=<?= htmlspecialchars($a['alert_id']) ?>">
                        Acknowledge
                    </a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php if ($hasPending): ?>
<script>
window.addEventListener('load', function () {
    try {
        let ctx = new (window.AudioContext || window.webkitAudioContext)();
        let o = ctx.createOscillator();
        let g = ctx.createGain();
        o.connect(g);
        g.connect(ctx.destination);
        o.frequency.value = 880;
        g.gain.value = 0.08;
        o.start();
        setTimeout(function () { o.stop(); }, 700);
    } catch (e) {
        console.log(e);
    }
});
</script>
<?php endif; ?>

<?php include 'includes/mobile_footer.php'; ?>
