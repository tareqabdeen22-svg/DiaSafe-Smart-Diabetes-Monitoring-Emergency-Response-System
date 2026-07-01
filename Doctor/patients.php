<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$doctor_id = (int)$_SESSION['doctor_id'];

$stmt = $conn->prepare("
    SELECT 
        p.*,
        u.name,
        u.email,
        u.phone,
        u.gender
    FROM patients p
    INNER JOIN users u ON p.user_id = u.user_id
    WHERE p.doctor_id = ?
    ORDER BY p.patient_id DESC
");
$stmt->bind_param('i', $doctor_id);
$stmt->execute();
$res = $stmt->get_result();

$page_title = 'My Patients';

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; show_flash(); ?>

    <div class="card card-soft form-card">
        <h5 class="fw-bold mb-3">My Patients</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle data-table nowrap w-100">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Status</th>
                        <th>Medical Report</th>
                        <th>Details</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($row['patient_id']) ?></td>
                            <td><?= e($row['name']) ?></td>
                            <td><?= e($row['email']) ?></td>
                            <td><?= e($row['phone'] ?? '-') ?></td>
                            <td><?= e($row['gender'] ?? '-') ?></td>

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
                                <?php if (!empty($row['medical_report'])): ?>
                                    <a href="../mobile/uploads/reports/<?= e($row['medical_report']) ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                        View Report
                                    </a>
                                <?php else: ?>
                                    <span class="text-secondary">No Report</span>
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
