<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Health Chart';

$caregiver_user_id = (int)$_SESSION['caregiver_user_id'];
$selected_patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

$patients_stmt = $conn->prepare("
    SELECT p.patient_id, u.name
    FROM patients p
    INNER JOIN users u ON p.user_id = u.user_id
    WHERE p.caregiver_user_id = ?
    ORDER BY u.name
");
$patients_stmt->bind_param("i", $caregiver_user_id);
$patients_stmt->execute();
$patients_res = $patients_stmt->get_result();

$linked_patients = [];
while ($p = $patients_res->fetch_assoc()) {
    $linked_patients[] = $p;
}

if ($selected_patient_id === 0 && count($linked_patients) > 0) {
    $selected_patient_id = (int)$linked_patients[0]['patient_id'];
}

$patient = null;
foreach ($linked_patients as $p) {
    if ((int)$p['patient_id'] === $selected_patient_id) {
        $patient = $p;
        break;
    }
}

$labels = [];
$values = [];
$status = 'No patient linked';

if ($patient) {
    $rq = $conn->prepare("
        SELECT DATE(date_time) d, ROUND(AVG(glucose_value),1) avg_val
        FROM glucose_readings
        WHERE patient_id=? AND date_time >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY DATE(date_time)
        ORDER BY d
    ");
    $rq->bind_param("i", $selected_patient_id);
    $rq->execute();
    $rr = $rq->get_result();

    while ($r = $rr->fetch_assoc()) {
        $labels[] = $r['d'];
        $values[] = (float)$r['avg_val'];
    }

    if (count($values) === 0) {
        $status = 'No readings were found for this patient in the last 30 days.';
    } else {
        $last = end($values);

        if ($last > 180) {
            $status = 'High risk: glucose is high. Doctor or hospital review is recommended.';
        } elseif ($last < 70) {
            $status = 'Low glucose risk: urgent follow-up is recommended.';
        } else {
            $status = 'Stable: latest average glucose is within the safe monitoring range.';
        }
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; ?>

    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <h3 class="mb-0">Caregiver Health Chart</h3>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="card card-soft form-card mb-4">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-12 col-md-8">
                    <label class="form-label">Select Patient</label>
                    <select name="patient_id" class="form-select">
                        <?php foreach ($linked_patients as $p): ?>
                            <option value="<?= e($p['patient_id']) ?>" <?= ((int)$p['patient_id'] === $selected_patient_id) ? 'selected' : '' ?>>
                                <?= e($p['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <button class="btn btn-primary w-100">Show Chart</button>
                </div>
            </form>
        </div>

        <div class="card card-soft form-card">
            <h5 class="fw-bold mb-3"><?= e($patient['name'] ?? 'No linked patient') ?></h5>

            <div class="alert alert-info">
                <?= e($status) ?>
            </div>

          <?php if ($patient && count($values) > 0): ?>
    <div style="height: 350px; width: 100%;">
        <canvas id="caregiverChart"></canvas>
    </div>
<?php else: ?>
    <div class="alert alert-warning mb-0">
        No chart data available for this patient.
    </div>
<?php endif; ?>
			
			
			
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartCanvas = document.getElementById('caregiverChart');

    if (chartCanvas && typeof Chart !== 'undefined') {
        new Chart(chartCanvas, {
            type: 'line',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Average Glucose',
                    data: <?= json_encode($values) ?>,
                    borderWidth: 2,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: false
                    }
                }
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
