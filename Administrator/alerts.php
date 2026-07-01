<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

if (isset($_GET['send_review_message'])) {
    $alert_id = (int)$_GET['send_review_message'];

    $stmt = $conn->prepare("SELECT patient_id FROM alerts WHERE alert_id=? LIMIT 1");
    $stmt->bind_param('i', $alert_id);
    $stmt->execute();
    $alert = $stmt->get_result()->fetch_assoc();

    if ($alert) {
        $title = 'Please review your doctor';
        $message = 'You did not respond to your health alerts. Please review your doctor as soon as possible.';
        $type = 'doctor_review';

        $stmt = $conn->prepare("INSERT INTO patient_messages(patient_id,title,message,message_type) VALUES(?,?,?,?)");
        $stmt->bind_param('isss', $alert['patient_id'], $title, $message, $type);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE alerts SET status='sent' WHERE alert_id=?");
        $stmt->bind_param('i', $alert_id);
        $stmt->execute();

        set_flash('success', 'Review doctor message sent to patient successfully');
    }

    header('Location: alerts.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $patient_id = (int)$_POST['patient_id'];
    $type = $_POST['type'] ?? 'reminder';
    $status = $_POST['status'] ?? 'pending';
    $message = trim($_POST['message'] ?? '');
    $timestamp = $_POST['timestamp'] ?? date('Y-m-d\TH:i');
    $timestamp = str_replace('T', ' ', $timestamp);

    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO alerts(patient_id,type,status,message,timestamp) VALUES(?,?,?,?,?)");
        $stmt->bind_param('issss', $patient_id, $type, $status, $message, $timestamp);
        $stmt->execute();
        set_flash('success', 'Alert added successfully');
    } elseif ($action === 'edit') {
        $id = (int)$_POST['alert_id'];
        $stmt = $conn->prepare("UPDATE alerts SET patient_id=?, type=?, status=?, message=?, timestamp=? WHERE alert_id=?");
        $stmt->bind_param('issssi', $patient_id, $type, $status, $message, $timestamp, $id);
        $stmt->execute();
        set_flash('success', 'Alert updated successfully');
    }

    header('Location: alerts.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM alerts WHERE alert_id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    set_flash('success', 'Alert deleted successfully');
    header('Location: alerts.php');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM alerts WHERE alert_id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$patients = $conn->query("
    SELECT p.patient_id, u.name
    FROM patients p
    LEFT JOIN users u ON p.user_id = u.user_id
    ORDER BY u.name
");
$pats = [];
while ($p = $patients->fetch_assoc()) {
    $pats[] = $p;
}

$res = $conn->query("
    SELECT a.*, u.name AS patient_name
    FROM alerts a
    LEFT JOIN patients p ON a.patient_id = p.patient_id
    LEFT JOIN users u ON p.user_id = u.user_id
    ORDER BY a.alert_id DESC
");

$page_title = 'Alerts';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; show_flash(); ?>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="card card-soft form-card">
                <h5 class="fw-bold mb-3"><?= $edit ? 'Edit Alert' : 'Add Alert' ?></h5>

                <form method="post">
                    <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
                    <?php if ($edit): ?>
                        <input type="hidden" name="alert_id" value="<?= e($edit['alert_id']) ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Patient</label>
                        <select class="form-select" name="patient_id" required>
                            <option value="">Select</option>
                            <?php foreach ($pats as $p): ?>
                                <option value="<?= e($p['patient_id']) ?>" <?= (($edit['patient_id'] ?? '') == $p['patient_id']) ? 'selected' : '' ?>>
                                    <?= e($p['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type">
                            <?php foreach (['reminder','emergency','high_glucose','low_glucose','medication'] as $t): ?>
                                <option value="<?= $t ?>" <?= (($edit['type'] ?? '') === $t) ? 'selected' : '' ?>>
                                    <?= ucfirst(str_replace('_', ' ', $t)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <?php foreach (['pending','sent','acknowledged','responded','resolved'] as $s): ?>
                                <option value="<?= $s ?>" <?= (($edit['status'] ?? 'pending') === $s) ? 'selected' : '' ?>>
                                    <?= ucfirst($s) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Timestamp</label>
                        <input type="datetime-local" class="form-control" name="timestamp" value="<?= isset($edit['timestamp']) ? date('Y-m-d\TH:i', strtotime($edit['timestamp'])) : date('Y-m-d\TH:i') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="3"><?= e($edit['message'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Save' ?></button>
                        <?php if ($edit): ?>
                            <a href="alerts.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card card-soft form-card alert-admin-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle data-table nowrap w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Time</th>
                                <th>Message</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = $res->fetch_assoc()): ?>
                                <?php
                                $badge = 'secondary';
                                if ($row['type'] === 'emergency') $badge = 'danger';
                                if ($row['type'] === 'high_glucose') $badge = 'warning';
                                if ($row['type'] === 'low_glucose') $badge = 'dark';
                                if ($row['status'] === 'resolved') $badge = 'success';
                                ?>
                                <tr>
                                    <td><?= e($row['alert_id']) ?></td>
                                    <td><?= e($row['patient_name']) ?></td>
                                    <td><?= e(str_replace('_', ' ', $row['type'])) ?></td>
                                    <td><span class="badge bg-<?= $badge ?>"><?= e($row['status']) ?></span></td>
                                    <td><?= e($row['timestamp']) ?></td>
                                    <td><?= e(mb_strimwidth($row['message'] ?? '', 0, 60, '...')) ?></td>
                                    <td>
                                        <a class="btn btn-sm btn-warning" href="alerts.php?edit=<?= e($row['alert_id']) ?>">Edit</a>
                                        <a class="btn btn-sm btn-info" href="alerts.php?send_review_message=<?= e($row['alert_id']) ?>" onclick="return confirm('Send doctor review message to this patient?')">Review Msg</a>
                                        <a class="btn btn-sm btn-danger" onclick="return confirmDelete()" href="alerts.php?delete=<?= e($row['alert_id']) ?>">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <audio id="alertSound" preload="auto">
                    <source src="assets/sounds/alert.mp3" type="audio/mpeg">
                </audio>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('click', function () {
    var audio = document.getElementById('alertSound');
    if (audio) {
        audio.play().catch(function(){});
    }
}, { once: true });
</script>

<?php include 'includes/footer.php'; ?>
