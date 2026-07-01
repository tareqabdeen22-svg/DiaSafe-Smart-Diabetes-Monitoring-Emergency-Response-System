<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$caregiver_user_id = (int)$_SESSION['caregiver_user_id'];

$page_title = 'Caregiver Dashboard';

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; show_flash(); ?>

    <div class="row g-4">
        <?php
        $cards = [
            ['Linked Patients', caregiver_count($conn, 'patients', $caregiver_user_id), 'bi-person-heart', 'bg-success'],
            ['Readings', caregiver_count($conn, 'glucose_readings', $caregiver_user_id), 'bi-activity', 'bg-info'],
            ['Alerts', caregiver_count($conn, 'alerts', $caregiver_user_id), 'bi-bell-fill', 'bg-danger'],
        ];

        foreach ($cards as $c):
        ?>
            <div class="col-12 col-md-6 col-xl">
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
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card card-soft form-card mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0">Linked Patients</h5>
            <a href="health_chart.php" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-graph-up"></i> Health Chart
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle data-table nowrap w-100">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>View</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $stmt = $conn->prepare("
                        SELECT p.*, u.name, u.phone
                        FROM patients p
                        INNER JOIN users u ON p.user_id = u.user_id
                        WHERE p.caregiver_user_id = ?
                        ORDER BY p.patient_id DESC
                    ");
                    $stmt->bind_param("i", $caregiver_user_id);
                    $stmt->execute();
                    $res = $stmt->get_result();

                    while ($row = $res->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= e($row['patient_id']) ?></td>
                            <td><?= e($row['name']) ?></td>
                            <td><?= e($row['phone'] ?? '-') ?></td>
                            <td>
                                <?php if ($row['patient_approval_status'] === 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php elseif ($row['patient_approval_status'] === 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Rejected</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="patient_view.php?id=<?= e($row['patient_id']) ?>" class="btn btn-sm btn-primary">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
