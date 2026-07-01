<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Feedback';
include 'includes/header.php';
include 'includes/sidebar.php';

$res = $conn->query("
    SELECT 
        f.*,
        u.name AS user_name,
        d.name AS doctor_name
    FROM feedback f
    LEFT JOIN users u ON f.user_id = u.user_id
    LEFT JOIN users d ON f.target_doctor_id = d.user_id
    ORDER BY f.created_at DESC
");
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; ?>

    <div class="container-fluid">
        <h3 class="mb-4">Customer Feedback</h3>

        <div class="card card-soft form-card p-3">
            <div class="table-responsive">
                <table class="table table-striped align-middle data-table nowrap w-100">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Type</th>
                            <th>Doctor</th>
                            <th>Rating</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($r = $res->fetch_assoc()): ?>
                            <tr>
                                <td><?= e($r['user_name'] ?? 'Guest') ?></td>
                                <td><?= e($r['feedback_type']) ?></td>
                                <td><?= e($r['doctor_name'] ?? '-') ?></td>
                                <td><?= e((int)$r['rating']) ?>/5</td>
                                <td><?= e($r['message']) ?></td>
                                <td><?= e($r['created_at']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
