<?php
$page_title = "Feedback";
require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];
$msg = '';

$doctors = $conn->query("SELECT user_id, name FROM users WHERE role='doctor' ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['feedback_type'] ?? 'general';
    $doctor_id = ($_POST['target_doctor_id'] !== '') ? (int)$_POST['target_doctor_id'] : null;
    $rating = (int)($_POST['rating'] ?? 5);
    $message = trim($_POST['message'] ?? '');

    if (!in_array($type, ['general','application','doctor'], true)) {
        $type = 'general';
    }

    if ($rating < 1 || $rating > 5) {
        $rating = 5;
    }

    if ($message !== '') {
        $st = $conn->prepare("
            INSERT INTO feedback(user_id, feedback_type, target_doctor_id, rating, message)
            VALUES(?,?,?,?,?)
        ");
        $st->bind_param("isiis", $user_id, $type, $doctor_id, $rating, $message);
        $st->execute();

        $msg = 'Thank you. Your feedback was saved.';
    }
}

include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-card">
        <h4><i class="bi bi-star"></i> Customer Feedback</h4>

        <?php if ($msg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="post">
            <label class="form-label">Feedback about</label>
            <select name="feedback_type" class="form-select mb-3">
                <option value="general">General</option>
                <option value="application">Application</option>
                <option value="doctor">Doctor</option>
            </select>

            <label class="form-label">Doctor (optional)</label>
            <select name="target_doctor_id" class="form-select mb-3">
                <option value="">No specific doctor</option>
                <?php while ($d = $doctors->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($d['user_id']) ?>"><?= htmlspecialchars($d['name']) ?></option>
                <?php endwhile; ?>
            </select>

            <label class="form-label">Rating</label>
            <select name="rating" class="form-select mb-3">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <option value="<?= $i ?>"><?= $i ?> Stars</option>
                <?php endfor; ?>
            </select>

            <label class="form-label">Your opinion</label>
            <textarea name="message" class="form-control mb-3" rows="5" placeholder="Write your experience with DiaSafe, doctors, alerts, or any service..." required></textarea>

            <button class="btn btn-mobile">Submit Feedback</button>
        </form>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
