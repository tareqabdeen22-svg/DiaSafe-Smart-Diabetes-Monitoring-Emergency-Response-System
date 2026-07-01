<?php
require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];
$error = "";

$stmt = $conn->prepare("SELECT patient_id, patient_approval_status FROM patients WHERE user_id=? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

if (!$patient || $patient['patient_approval_status'] !== 'approved') {
    header("Location: pending_approval.php");
    exit;
}

$patient_id = (int)$patient['patient_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $glucose_value = trim($_POST['glucose_value'] ?? '');
    $reading_type = $_POST['reading_type'] ?? 'random';
    $notes = trim($_POST['notes'] ?? '');

    if (!in_array($reading_type, ['fasting','before_meal','after_meal','random','bedtime'], true)) {
        $reading_type = 'random';
    }

    if ($glucose_value === '' || !is_numeric($glucose_value)) {
        $error = "Please enter a valid glucose value.";
    } else {
        $value = (float)$glucose_value;

        $stmt2 = $conn->prepare("
            INSERT INTO glucose_readings (patient_id, glucose_value, reading_type, notes, date_time)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt2->bind_param("idss", $patient_id, $value, $reading_type, $notes);
        $stmt2->execute();

        if ($value < 70 || $value > 180) {
            if ($value < 70) {
                $type = "low_glucose";
                $message = "Low glucose detected. Please take action and contact your doctor if needed.";
            } else {
                $type = "high_glucose";
                $message = "High glucose detected. Please follow your health plan and contact your doctor if needed.";
            }

            $stmt3 = $conn->prepare("
                INSERT INTO alerts (patient_id, type, status, message, timestamp)
                VALUES (?, ?, 'pending', ?, NOW())
            ");
            $stmt3->bind_param("iss", $patient_id, $type, $message);
            $stmt3->execute();

            $title = $value < 70 ? 'Low Glucose Alert' : 'High Glucose Alert';
            $n_type = $value < 70 ? 'danger' : 'warning';

            $notification = $conn->prepare("
                INSERT INTO notifications (user_id, title, message, type)
                VALUES (?, ?, ?, ?)
            ");
            $notification->bind_param("isss", $user_id, $title, $message, $n_type);
            $notification->execute();
        }

        header("Location: readings.php");
        exit;
    }
}

$page_title = "Add Reading";
include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="mobile-header">
        <div class="mobile-header-top">
            <div>
                <small>Glucose Tracking</small>
                <h4 class="fw-bold mb-0">Add Reading</h4>
            </div>
            <img src="assets/img/logo.png" alt="DiaSafe">
        </div>
    </div>

    <div class="mobile-content">
        <div class="auth-card">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Glucose Value mg/dL</label>
                    <input type="number" step="0.01" name="glucose_value" class="form-control" required placeholder="Example: 120">
                </div>

                <div class="mb-3">
                    <label class="form-label">Reading Type</label>
                    <select name="reading_type" class="form-select">
                        <option value="fasting">Fasting</option>
                        <option value="before_meal">Before Meal</option>
                        <option value="after_meal">After Meal</option>
                        <option value="random" selected>Random</option>
                        <option value="bedtime">Bedtime</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Optional note"></textarea>
                </div>

                <button class="btn btn-mobile mb-3">Save Reading</button>
                <a href="readings.php" class="btn btn-outline-mobile">Back to Readings</a>
            </form>
        </div>

        <div class="info-card mt-3">
            <h6 class="fw-bold">Important</h6>
            <p class="text-muted small mb-0">
                If your glucose is very low or very high and you feel unwell, contact your doctor or emergency contact immediately.
            </p>
        </div>
    </div>

    <?php include 'includes/mobile_nav.php'; ?>
</div>

<?php include 'includes/mobile_footer.php'; ?>
