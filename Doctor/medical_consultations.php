<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Medical Consultations';
$doctor_id = (int)$_SESSION['doctor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['consultation_id'] ?? 0);
    $reply = trim($_POST['doctor_reply'] ?? '');

    if ($reply === '') {
        set_flash('error', 'Reply cannot be empty.');
    } else {
        $st = $conn->prepare("
            UPDATE medical_consultations
            SET doctor_reply=?, status='answered', replied_at=NOW()
            WHERE consultation_id=? AND doctor_id=?
        ");
        $st->bind_param("sii", $reply, $id, $doctor_id);
        $st->execute();

        set_flash('success', 'Reply saved successfully.');
    }

    header('Location: medical_consultations.php');
    exit;
}

include 'includes/header.php';
include 'includes/sidebar.php';

$q = $conn->prepare("
    SELECT mc.*, u.name AS patient_name
    FROM medical_consultations mc
    INNER JOIN patients p ON mc.patient_id = p.patient_id
    INNER JOIN users u ON p.user_id = u.user_id
    WHERE mc.doctor_id = ?
    ORDER BY mc.created_at DESC
");
$q->bind_param("i", $doctor_id);
$q->execute();
$res = $q->get_result();
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; show_flash(); ?>

    <div class="container-fluid">
        <h3 class="mb-4">Medical Consultations</h3>

        <?php if ($res->num_rows === 0): ?>
            <div class="card card-soft form-card">
                <p class="text-secondary mb-0">No medical consultations found.</p>
            </div>
        <?php endif; ?>

        <?php while ($r = $res->fetch_assoc()): ?>
            <div class="card card-soft form-card mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                    <div>
                        <h5 class="fw-bold mb-1"><?= e($r['subject']) ?></h5>
                        <small class="text-secondary">
                            <?= e($r['patient_name']) ?> -
                            <?= e($r['created_at']) ?>
                        </small>
                    </div>

                    <?php if ($r['status'] === 'answered'): ?>
                        <span class="badge bg-success">Answered</span>
                    <?php elseif ($r['status'] === 'closed'): ?>
                        <span class="badge bg-secondary">Closed</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php endif; ?>
                </div>

                <hr>

                <p><?= nl2br(e($r['message'])) ?></p>

                <form method="post">
                    <input type="hidden" name="consultation_id" value="<?= e($r['consultation_id']) ?>">

                    <label class="form-label fw-semibold">Doctor Reply</label>
                    <textarea name="doctor_reply" class="form-control mb-2" rows="3" required><?= e($r['doctor_reply'] ?? '') ?></textarea>

                    <button class="btn btn-primary">Save Reply</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
