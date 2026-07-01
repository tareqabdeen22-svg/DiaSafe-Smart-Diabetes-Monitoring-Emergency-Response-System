<?php
$page_title = "Medical Consultation";
require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];
$msg = '';

$pq = $conn->prepare("SELECT patient_id, doctor_id FROM patients WHERE user_id=? LIMIT 1");
$pq->bind_param("i", $user_id);
$pq->execute();
$patient = $pq->get_result()->fetch_assoc();

if (!$patient) {
    header("Location: pending_approval.php");
    exit;
}

$patient_id = (int)$patient['patient_id'];
$doctor_id = !empty($patient['doctor_id']) ? (int)$patient['doctor_id'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$doctor_id) {
        $msg = 'No doctor assigned yet. Please wait until the admin assigns a doctor.';
    } elseif ($subject !== '' && $message !== '') {
        $st = $conn->prepare("
            INSERT INTO medical_consultations(patient_id, doctor_id, subject, message, status)
            VALUES(?,?,?,?, 'pending')
        ");
        $st->bind_param("iiss", $patient_id, $doctor_id, $subject, $message);
        $st->execute();

        $msg = 'Your consultation request was sent successfully.';
    }
}

$list = $conn->prepare("
    SELECT mc.*, u.name AS doctor_name
    FROM medical_consultations mc
    LEFT JOIN users u ON mc.doctor_id = u.user_id
    WHERE mc.patient_id=?
    ORDER BY mc.created_at DESC
");
$list->bind_param("i", $patient_id);
$list->execute();
$consultations = $list->get_result();

include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-card">
        <h4><i class="bi bi-chat-dots"></i> Medical Consultation</h4>

        <?php if ($msg): ?>
            <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="post" class="mb-4">
            <label class="form-label">Subject</label>
            <input name="subject" class="form-control mb-3" required>

            <label class="form-label">Your message</label>
            <textarea name="message" rows="4" class="form-control mb-3" required></textarea>

            <button class="btn btn-mobile">Send Consultation</button>
        </form>

        <h5>Previous Consultations</h5>

        <?php if ($consultations->num_rows === 0): ?>
            <div class="alert alert-info">No consultations yet.</div>
        <?php endif; ?>

        <?php while ($r = $consultations->fetch_assoc()): ?>
            <div class="mini-card mb-3">
                <b><?= htmlspecialchars($r['subject']) ?></b><br>
                <small>
                    <?= htmlspecialchars($r['created_at']) ?> -
                    <?= htmlspecialchars($r['status']) ?> -
                    Dr. <?= htmlspecialchars($r['doctor_name'] ?? 'Doctor') ?>
                </small>
                <p><?= nl2br(htmlspecialchars($r['message'])) ?></p>

                <?php if (!empty($r['doctor_reply'])): ?>
                    <div class="alert alert-info">
                        <b>Doctor Reply:</b><br><?= nl2br(htmlspecialchars($r['doctor_reply'])) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
