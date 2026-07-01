<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Doctors Chart';
include 'includes/header.php';
include 'includes/sidebar.php';

$q = $conn->query("
    SELECT 
        u.user_id,
        u.name,
        COUNT(DISTINCT p.patient_id) AS total_patients,
        COUNT(gr.reading_id) AS total_readings
    FROM users u
    LEFT JOIN patients p ON p.doctor_id = u.user_id
    LEFT JOIN glucose_readings gr ON gr.patient_id = p.patient_id
    WHERE u.role = 'doctor'
    GROUP BY u.user_id, u.name
    ORDER BY total_patients DESC
");

$names = [];
$patients = [];
$readings = [];
$rows = [];

while ($r = $q->fetch_assoc()) {
    $rows[] = $r;
    $names[] = $r['name'];
    $patients[] = (int)$r['total_patients'];
    $readings[] = (int)$r['total_readings'];
}
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; ?>

    <div class="container-fluid">
        <h3 class="mb-4">Doctors Activity Chart</h3>

<div class="card card-soft form-card p-4 mb-4">
    <div style="height:350px;">
        <canvas id="doctorsChart"></canvas>
    </div>
</div>

        <div class="card card-soft form-card p-3">
            <div class="table-responsive">
                <table class="table table-striped align-middle data-table nowrap w-100">
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Patients</th>
                            <th>Readings</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td><?= e($r['name']) ?></td>
                                <td><?= e($r['total_patients']) ?></td>
                                <td><?= e($r['total_readings']) ?></td>
                                <td>
                                    <?php if ((int)$r['total_patients'] === 0): ?>
                                        <span class="badge bg-danger">No patients - review doctor</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartCanvas = document.getElementById('doctorsChart');

    if (chartCanvas && typeof Chart !== 'undefined') {
        new Chart(chartCanvas, {
            type: 'bar',
            data: {
                labels: <?= json_encode($names) ?>,
                datasets: [
                    {
                        label: 'Patients',
                        data: <?= json_encode($patients) ?>,
                        borderWidth: 1
                    },
                    {
                        label: 'Readings',
                        data: <?= json_encode($readings) ?>,
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
