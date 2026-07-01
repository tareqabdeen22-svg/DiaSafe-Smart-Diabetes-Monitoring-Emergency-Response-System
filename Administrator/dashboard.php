<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Dashboard';
include 'includes/header.php';
include 'includes/sidebar.php';

function safe_count($conn, $table) {
    $allowed = ['users','patients','glucose_readings','alerts','reports','feedback'];
    if (!in_array($table, $allowed, true)) return 0;
    $q = $conn->query("SELECT COUNT(*) AS c FROM `$table`");
    return $q ? (int)$q->fetch_assoc()['c'] : 0;
}
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; ?>
    <?php show_flash(); ?>

    <div class="row g-4">
        <?php
        $cards = [
            ['Users', safe_count($conn, 'users'), 'bi-people-fill', 'bg-primary', 'users.php'],
            ['Patients', safe_count($conn, 'patients'), 'bi-person-vcard-fill', 'bg-success', 'patients.php'],
            ['Readings', safe_count($conn, 'glucose_readings'), 'bi-activity', 'bg-info', 'readings.php'],
            ['Alerts', safe_count($conn, 'alerts'), 'bi-bell-fill', 'bg-danger', 'alerts.php'],
            ['Feedback', safe_count($conn, 'feedback'), 'bi-chat-left-heart-fill', 'bg-warning', 'feedback.php'],
        ];

        foreach ($cards as $c):
        ?>
            <div class="col-12 col-md-6 col-xl">
                <a href="<?= e($c[4]) ?>" class="text-decoration-none text-dark">
                    <div class="card card-soft stat-card h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-secondary"><?= e($c[0]) ?></div>
                                <div class="display-6 fw-bold"><?= e($c[1]) ?></div>
                            </div>
                            <div class="stat-icon <?= e($c[3]) ?>">
                                <i class="bi <?= e($c[2]) ?>"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12 col-lg-7">
            <div class="card card-soft form-card h-100 text-center">
                <h5 class="fw-bold mb-3">Welcome to DiaSafe Admin</h5>
                <p class="text-secondary mb-3">
                    Monitor patients, doctors, caregivers, alerts, readings, feedback, and reports from one place.
                </p>
                <center><img src="assets/img/logo.png" class="img-fluid" style="max-width:220px;" alt="DiaSafe Logo"></center>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card card-soft form-card h-100">
                <h5 class="fw-bold mb-3">Quick Links</h5>
                <div class="d-grid gap-2">
                    <a href="users.php" class="btn btn-outline-primary">Manage Users</a>
                    <a href="patients.php" class="btn btn-outline-success">Manage Patients</a>
                    <a href="readings.php" class="btn btn-outline-info">Manage Readings</a>
                    <a href="alerts.php" class="btn btn-outline-danger">Manage Alerts</a>
                    <a href="doctors_chart.php" class="btn btn-outline-secondary">Doctors Activity Chart</a>
                    <a href="feedback.php" class="btn btn-outline-warning">Customer Feedback</a>
                    <a href="reports.php" class="btn btn-outline-dark">Reports</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
