<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$doctor_id = (int)$_SESSION['doctor_id'];

$page_title = 'Doctor Dashboard';

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; show_flash(); ?>

    <div class="row g-4">
        <?php
        $cards = [
            ['My Patients', doctor_count($conn, 'patients', $doctor_id), 'bi-person-vcard-fill', 'bg-success', 'patients.php'],
            ['Readings', doctor_count($conn, 'glucose_readings', $doctor_id), 'bi-activity', 'bg-info', 'patients.php'],
            ['Alerts', doctor_count($conn, 'alerts', $doctor_id), 'bi-bell-fill', 'bg-danger', 'patients.php'],
            ['Consultations', doctor_count($conn, 'medical_consultations', $doctor_id), 'bi-chat-dots-fill', 'bg-primary', 'medical_consultations.php'],
            ['Diet Plans', doctor_count($conn, 'diet_plans', $doctor_id), 'bi-clipboard2-heart-fill', 'bg-warning', 'diet_plans.php'],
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
                <h5 class="fw-bold mb-3">Welcome to DiaSafe Doctor Panel</h5>

                <center><img src="assets/img/logo.png" class="img-fluid mb-3" style="max-width:220px;" alt="DiaSafe Logo"></center>

                <p class="text-secondary">
                    This doctor panel allows you to monitor assigned patients, review glucose readings, follow alerts,
                    answer medical consultations, create diet plans, and publish health posts.
                </p>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card card-soft form-card h-100">
                <h5 class="fw-bold mb-3">Quick Links</h5>

                <div class="d-grid gap-2">
                    <a href="patients.php" class="btn btn-outline-success">View My Patients</a>
                    <a href="medical_consultations.php" class="btn btn-outline-primary">Medical Consultations</a>
                    <a href="diet_plans.php" class="btn btn-outline-warning">Diet Plans</a>
                    <a href="posts.php" class="btn btn-outline-info">Doctor Posts</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
