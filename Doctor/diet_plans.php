<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Diet Plans';
$doctor_id = (int)$_SESSION['doctor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = (int)($_POST['patient_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $breakfast = trim($_POST['breakfast'] ?? '');
    $lunch = trim($_POST['lunch'] ?? '');
    $dinner = trim($_POST['dinner'] ?? '');
    $snacks = trim($_POST['snacks'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    $check = $conn->prepare("SELECT patient_id FROM patients WHERE patient_id=? AND doctor_id=? LIMIT 1");
    $check->bind_param("ii", $patient_id, $doctor_id);
    $check->execute();

    if ($check->get_result()->num_rows === 0) {
        set_flash('error', 'Invalid patient selected.');
    } else {
        $st = $conn->prepare("
            INSERT INTO diet_plans(patient_id, doctor_id, title, breakfast, lunch, dinner, snacks, notes)
            VALUES(?,?,?,?,?,?,?,?)
        ");
        $st->bind_param("iissssss", $patient_id, $doctor_id, $title, $breakfast, $lunch, $dinner, $snacks, $notes);
        $st->execute();
        set_flash('success', 'Diet plan saved successfully.');
    }

    header('Location: diet_plans.php');
    exit;
}

include 'includes/header.php';
include 'includes/sidebar.php';

$patients = $conn->prepare("
    SELECT p.patient_id, u.name
    FROM patients p
    INNER JOIN users u ON p.user_id = u.user_id
    WHERE p.doctor_id = ?
    ORDER BY u.name
");
$patients->bind_param("i", $doctor_id);
$patients->execute();
$prs = $patients->get_result();

$selected_patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

$plans = $conn->prepare("
    SELECT dp.*, u.name AS patient_name
    FROM diet_plans dp
    INNER JOIN patients p ON dp.patient_id = p.patient_id
    INNER JOIN users u ON p.user_id = u.user_id
    WHERE dp.doctor_id = ?
    ORDER BY dp.created_at DESC
");
$plans->bind_param("i", $doctor_id);
$plans->execute();
$plans_res = $plans->get_result();
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; show_flash(); ?>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="card card-soft form-card">
                <h5 class="fw-bold mb-3">Create Diet Plan</h5>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Patient</label>
                        <select name="patient_id" class="form-select" required>
                            <option value="">Select Patient</option>
                            <?php while ($p = $prs->fetch_assoc()): ?>
                                <option value="<?= e($p['patient_id']) ?>" <?= ($selected_patient_id === (int)$p['patient_id']) ? 'selected' : '' ?>>
                                    <?= e($p['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Plan Title</label>
                        <input name="title" class="form-control" placeholder="Balanced diabetes meal plan" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Breakfast</label>
                        <textarea name="breakfast" class="form-control" rows="2" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lunch</label>
                        <textarea name="lunch" class="form-control" rows="2" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dinner</label>
                        <textarea name="dinner" class="form-control" rows="2" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Snacks</label>
                        <textarea name="snacks" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>

                    <button class="btn btn-primary">Save Diet Plan</button>
                </form>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card card-soft form-card">
                <h5 class="fw-bold mb-3">My Diet Plans</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle data-table nowrap w-100">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Title</th>
                                <th>Breakfast</th>
                                <th>Lunch</th>
                                <th>Dinner</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($plan = $plans_res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= e($plan['patient_name']) ?></td>
                                    <td><?= e($plan['title']) ?></td>
                                    <td><?= e(mb_strimwidth($plan['breakfast'] ?? '', 0, 40, '...')) ?></td>
                                    <td><?= e(mb_strimwidth($plan['lunch'] ?? '', 0, 40, '...')) ?></td>
                                    <td><?= e(mb_strimwidth($plan['dinner'] ?? '', 0, 40, '...')) ?></td>
                                    <td><?= e($plan['created_at']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
