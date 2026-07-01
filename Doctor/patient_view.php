<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$doctor_id = (int)$_SESSION['doctor_id'];
$patient_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("
    SELECT 
        p.*,
        u.name,
        u.email,
        u.phone,
        u.gender,
        u.date_of_birth,
        c.name AS caregiver_name,
        c.phone AS caregiver_phone
    FROM patients p
    INNER JOIN users u ON p.user_id = u.user_id
    LEFT JOIN users c ON p.caregiver_user_id = c.user_id
    WHERE p.patient_id = ? AND p.doctor_id = ?
    LIMIT 1
");

$stmt->bind_param("ii", $patient_id, $doctor_id);
$stmt->execute();

$patient = $stmt->get_result()->fetch_assoc();

if (!$patient) {
    set_flash('error', 'Patient not found or not assigned to you.');
    header('Location: patients.php');
    exit;
}

$readings_stmt = $conn->prepare("
    SELECT *
    FROM glucose_readings
    WHERE patient_id = ?
    ORDER BY date_time DESC
    LIMIT 20
");
$readings_stmt->bind_param("i", $patient_id);
$readings_stmt->execute();
$readings = $readings_stmt->get_result();

$alerts_stmt = $conn->prepare("
    SELECT *
    FROM alerts
    WHERE patient_id = ?
    ORDER BY timestamp DESC
    LIMIT 10
");
$alerts_stmt->bind_param("i", $patient_id);
$alerts_stmt->execute();
$alerts = $alerts_stmt->get_result();

$plans_stmt = $conn->prepare("
    SELECT *
    FROM diet_plans
    WHERE patient_id = ? AND doctor_id = ?
    ORDER BY created_at DESC
    LIMIT 5
");
$plans_stmt->bind_param("ii", $patient_id, $doctor_id);
$plans_stmt->execute();
$diet_plans = $plans_stmt->get_result();

$page_title = 'Patient Details';

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; ?>

    <div class="mb-3 d-flex flex-wrap gap-2">
        <a href="patients.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Back to Patients
        </a>

        <a href="diet_plans.php?patient_id=<?= e($patient_id) ?>" class="btn btn-outline-warning btn-sm">
            <i class="bi bi-clipboard2-heart"></i> Create Diet Plan
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card card-soft form-card h-100">
                <h5 class="fw-bold mb-3">Patient Information</h5>

                <p><strong>Name:</strong> <?= e($patient['name']) ?></p>
                <p><strong>Email:</strong> <?= e($patient['email']) ?></p>
                <p><strong>Phone:</strong> <?= e($patient['phone'] ?? '-') ?></p>
                <p><strong>Gender:</strong> <?= e($patient['gender'] ?? '-') ?></p>
                <p><strong>Date of Birth:</strong> <?= e($patient['date_of_birth'] ?? '-') ?></p>
                <p><strong>Age:</strong> <?= e($patient['age'] ?? '-') ?></p>
                <p><strong>Address:</strong> <?= e($patient['address'] ?? '-') ?></p>

                <hr>

                <h6 class="fw-bold">Caregiver</h6>
                <p><strong>Name:</strong> <?= e($patient['caregiver_name'] ?? '-') ?></p>
                <p><strong>Phone:</strong> <?= e($patient['caregiver_phone'] ?? '-') ?></p>

                <hr>

                <h6 class="fw-bold">Medical Information</h6>
                <p class="text-secondary">
                    <?= nl2br(e($patient['medical_info'] ?? 'No medical information')) ?>
                </p>

                <h6 class="fw-bold mt-3">Emergency Contact</h6>
                <p><strong>Name:</strong> <?= e($patient['emergency_contact_name'] ?? '-') ?></p>
                <p><strong>Phone:</strong> <?= e($patient['emergency_contact_phone'] ?? '-') ?></p>

                <div class="d-grid gap-2 mt-3">
                    <?php if (!empty($patient['id_image'])): ?>
                        <a href="../mobile/uploads/ids/<?= e($patient['id_image']) ?>" target="_blank" class="btn btn-outline-primary">
                            View ID Image
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($patient['medical_report'])): ?>
                        <a href="../mobile/uploads/reports/<?= e($patient['medical_report']) ?>" target="_blank" class="btn btn-outline-info">
                            View Medical Report
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card card-soft form-card mb-4">
                <h5 class="fw-bold mb-3">Latest Glucose Readings</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle data-table nowrap w-100">
                        <thead>
                            <tr>
                                <th>Value</th>
                                <th>Type</th>
                                <th>Notes</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($r = $readings->fetch_assoc()): ?>
                                <?php
                                $value = (float)$r['glucose_value'];
                                $badge = 'success';

                                if ($value < 70) {
                                    $badge = 'danger';
                                } elseif ($value > 180) {
                                    $badge = 'warning text-dark';
                                }
                                ?>

                                <tr>
                                    <td>
                                        <span class="badge bg-<?= $badge ?>">
                                            <?= e($r['glucose_value']) ?> mg/dL
                                        </span>
                                    </td>
                                    <td><?= e($r['reading_type']) ?></td>
                                    <td><?= e($r['notes'] ?? '-') ?></td>
                                    <td><?= e($r['date_time']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card card-soft form-card mb-4">
                <h5 class="fw-bold mb-3">Recent Alerts</h5>

                <?php if ($alerts->num_rows == 0): ?>
                    <p class="text-secondary">No alerts found.</p>
                <?php endif; ?>

                <?php while ($a = $alerts->fetch_assoc()): ?>
                    <div class="alert alert-light border rounded-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong><?= e(str_replace('_', ' ', $a['type'])) ?></strong>

                            <?php if ($a['status'] === 'resolved'): ?>
                                <span class="badge bg-success">Resolved</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><?= e($a['status']) ?></span>
                            <?php endif; ?>
                        </div>

                        <p class="mb-1 mt-2"><?= e($a['message'] ?? '') ?></p>
                        <small class="text-secondary"><?= e($a['timestamp']) ?></small>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="card card-soft form-card">
                <h5 class="fw-bold mb-3">Latest Diet Plans</h5>

                <?php if ($diet_plans->num_rows == 0): ?>
                    <p class="text-secondary">No diet plans found.</p>
                <?php endif; ?>

                <?php while ($plan = $diet_plans->fetch_assoc()): ?>
                    <div class="border rounded-4 p-3 mb-3">
                        <h6 class="fw-bold"><?= e($plan['title']) ?></h6>
                        <p class="mb-1"><strong>Breakfast:</strong> <?= e($plan['breakfast'] ?? '-') ?></p>
                        <p class="mb-1"><strong>Lunch:</strong> <?= e($plan['lunch'] ?? '-') ?></p>
                        <p class="mb-1"><strong>Dinner:</strong> <?= e($plan['dinner'] ?? '-') ?></p>
                        <p class="mb-1"><strong>Snacks:</strong> <?= e($plan['snacks'] ?? '-') ?></p>
                        <small class="text-secondary"><?= e($plan['created_at']) ?></small>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
