<?php
require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];

$stmt = $conn->prepare("
    SELECT p.*, u.name, u.email, u.phone
    FROM patients p
    INNER JOIN users u ON p.user_id = u.user_id
    WHERE p.user_id=?
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

if (!$patient || $patient['patient_approval_status'] !== 'approved') {
    header("Location: pending_approval.php");
    exit;
}

$patient_id = (int)$patient['patient_id'];

$latest_stmt = $conn->prepare("
    SELECT *
    FROM glucose_readings
    WHERE patient_id=?
    ORDER BY date_time DESC
    LIMIT 1
");
$latest_stmt->bind_param("i", $patient_id);
$latest_stmt->execute();
$latest = $latest_stmt->get_result()->fetch_assoc();

$count_stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM glucose_readings
    WHERE patient_id=?
");
$count_stmt->bind_param("i", $patient_id);
$count_stmt->execute();
$total_readings = (int)$count_stmt->get_result()->fetch_assoc()['total'];

$alerts_stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM alerts
    WHERE patient_id=?
");
$alerts_stmt->bind_param("i", $patient_id);
$alerts_stmt->execute();
$total_alerts = (int)$alerts_stmt->get_result()->fetch_assoc()['total'];

$pending_stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM alerts
    WHERE patient_id=?
    AND status IN ('pending','sent')
");
$pending_stmt->bind_param("i", $patient_id);
$pending_stmt->execute();
$pending_alerts = (int)$pending_stmt->get_result()->fetch_assoc()['total'];

$chart_stmt = $conn->prepare("
    SELECT glucose_value,
    DATE_FORMAT(date_time, '%m-%d %H:%i') AS reading_time
    FROM glucose_readings
    WHERE patient_id=?
    ORDER BY date_time DESC
    LIMIT 10
");
$chart_stmt->bind_param("i", $patient_id);
$chart_stmt->execute();
$chart_result = $chart_stmt->get_result();

$chart_labels = [];
$chart_values = [];
$rows = [];

while ($c = $chart_result->fetch_assoc()) {
    $rows[] = $c;
}

$rows = array_reverse($rows);

foreach ($rows as $c) {
    $chart_labels[] = $c['reading_time'];
    $chart_values[] = (float)$c['glucose_value'];
}

$posts_stmt = $conn->query("
    SELECT dp.*, u.name AS doctor_name
    FROM doctor_posts dp
    LEFT JOIN users u ON dp.doctor_id = u.user_id
    WHERE dp.status='published'
    ORDER BY dp.created_at DESC
    LIMIT 3
");

$page_title = "Dashboard";
include 'includes/mobile_header.php';
?>

<style>
.quick-actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 15px;
}

.quick-btn {
    background: #ffffff;
    border-radius: 22px;
    padding: 18px 10px;
    text-align: center;
    text-decoration: none;
    color: #0f766e;
    box-shadow: 0 8px 25px rgba(15, 118, 110, 0.12);
    border: 1px solid #d9f0ee;
    transition: 0.2s ease;
}

.quick-btn i {
    display: block;
    font-size: 28px;
    margin-bottom: 8px;
    color: #0f766e;
}

.quick-btn span {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #164e63;
}

.quick-btn:hover,
.quick-btn:active {
    background: #ecfdf5;
    transform: translateY(-3px);
}

.doctor-post-card {
    background: #ffffff;
    border-radius: 22px;
    padding: 16px;
    margin-bottom: 14px;
    border: 1px solid #d9f0ee;
    box-shadow: 0 8px 22px rgba(15, 118, 110, 0.10);
}

.doctor-post-card h6 {
    color: #0f766e;
    margin-bottom: 6px;
}

.doctor-post-card small {
    color: #64748b;
}

.doctor-post-card p {
    color: #334155;
    margin-bottom: 0;
}

.section-title-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.section-title-row a {
    font-size: 12px;
    border-radius: 20px;
    padding: 6px 12px;
}

@media (max-width: 420px) {
    .quick-actions {
        gap: 8px;
    }

    .quick-btn {
        padding: 15px 6px;
        border-radius: 18px;
    }

    .quick-btn i {
        font-size: 24px;
    }

    .quick-btn span {
        font-size: 12px;
    }
}
</style>

<div class="mobile-screen">

    <div class="mobile-header">
        <div class="mobile-header-top">
            <div>
                <small>Welcome back</small>
                <h4 class="fw-bold mb-0">
                    <?= htmlspecialchars($_SESSION['mobile_name']) ?>
                </h4>
            </div>

            <img src="assets/img/logo.png" alt="DiaSafe">
        </div>

        <p class="mt-3 mb-0">
            Keep tracking your glucose levels and follow your health instructions.
        </p>
    </div>

    <div class="mobile-content">

        <div class="info-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Latest Glucose Reading</p>

                    <?php if ($latest): ?>
                        <h2 class="fw-bold mb-0">
                            <?= htmlspecialchars($latest['glucose_value']) ?> mg/dL
                        </h2>
                        <small class="text-muted">
                            <?= htmlspecialchars($latest['date_time']) ?>
                        </small>
                    <?php else: ?>
                        <h5 class="fw-bold mb-0">No readings yet</h5>
                        <small class="text-muted">Add your first reading now</small>
                    <?php endif; ?>
                </div>

                <div style="font-size:42px;color:#0f766e;">
                    <i class="bi bi-droplet-half"></i>
                </div>
            </div>

            <a href="add_reading.php" class="btn btn-mobile mt-3">
                Add New Reading
            </a>
        </div>

        <div class="quick-actions">

            <a href="diet_plans.php" class="quick-btn">
                <i class="bi bi-clipboard2-heart"></i>
                <span>Diet Plans</span>
            </a>

            <a href="doctor_posts.php" class="quick-btn">
                <i class="bi bi-megaphone"></i>
                <span>Doctor Posts</span>
            </a>

            <a href="messages.php" class="quick-btn">
                <i class="bi bi-chat-dots"></i>
                <span>Messages</span>
            </a>

        </div>

        <div class="stat-grid mt-3">

            <div class="stat-card">
                <i class="bi bi-clipboard2-pulse"></i>
                <h4><?= htmlspecialchars($total_readings) ?></h4>
                <p>Total Readings</p>
            </div>

            <div class="stat-card">
                <i class="bi bi-bell"></i>
                <h4><?= htmlspecialchars($total_alerts) ?></h4>
                <p>Total Alerts</p>
            </div>

            <div class="stat-card">
                <i class="bi bi-exclamation-triangle"></i>
                <h4><?= htmlspecialchars($pending_alerts) ?></h4>
                <p>Pending Alerts</p>
            </div>

            <div class="stat-card">
                <i class="bi bi-shield-check"></i>
                <h4>Active</h4>
                <p>Account Status</p>
            </div>

        </div>

        <div class="info-card mt-3">
            <h5 class="fw-bold mb-3">Glucose Trend</h5>

            <?php if (count($chart_values) > 0): ?>
                <div style="height:350px; width:100%;">
                    <canvas id="glucoseChart"></canvas>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0">
                    No glucose chart data available yet.
                </div>
            <?php endif; ?>
        </div>

        <div class="info-card mt-3">
            <div class="section-title-row mb-3">
                <h5 class="fw-bold mb-0">Latest Doctor Posts</h5>

                <a href="doctor_posts.php" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>

            <?php if ($posts_stmt->num_rows == 0): ?>
                <div class="alert alert-info">
                    No doctor posts available yet.
                </div>
            <?php endif; ?>

            <?php while ($post = $posts_stmt->fetch_assoc()): ?>
                <div class="doctor-post-card">
                    <h6 class="fw-bold">
                        <?= htmlspecialchars($post['title']) ?>
                    </h6>

                    <small>
                        Dr. <?= htmlspecialchars($post['doctor_name'] ?? 'Doctor') ?>
                    </small>

                    <hr>

                    <p style="line-height:1.7;">
                        <?= nl2br(htmlspecialchars(substr($post['post_content'], 0, 180))) ?>...
                    </p>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="info-card mt-3">
            <h5 class="fw-bold">Quick Health Guide</h5>

            <p class="text-muted mb-3">
                Learn when glucose levels may be dangerous and what actions you should take.
            </p>

            <a href="guides.php" class="btn btn-outline-mobile">
                Open Patient Guides
            </a>
        </div>

    </div>

    <?php include 'includes/mobile_nav.php'; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const glucoseCanvas = document.getElementById('glucoseChart');

    if (glucoseCanvas && typeof Chart !== 'undefined') {

        new Chart(glucoseCanvas, {
            type: 'line',
            data: {
                labels: <?= json_encode($chart_labels) ?>,
                datasets: [{
                    label: 'Glucose Level',
                    data: <?= json_encode($chart_values) ?>,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false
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

<?php include 'includes/mobile_footer.php'; ?>