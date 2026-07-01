<?php
$page_title = "Doctor Posts";

require_once 'includes/mobile_auth.php';
require_once 'config/db.php';

$user_id = (int)$_SESSION['mobile_user_id'];

$q = $conn->prepare("
    SELECT patient_id 
    FROM patients 
    WHERE user_id=? 
    LIMIT 1
");
$q->bind_param("i", $user_id);
$q->execute();

$patient = $q->get_result()->fetch_assoc();

if (!$patient) {
    header("Location: pending_approval.php");
    exit;
}

$posts = $conn->query("
    SELECT 
        dp.*,
        u.name AS doctor_name
    FROM doctor_posts dp
    LEFT JOIN users u 
        ON dp.doctor_id = u.user_id
    WHERE dp.status='published'
    ORDER BY dp.created_at DESC
");

include 'includes/mobile_header.php';
?>

<div class="mobile-screen">

    <div class="mobile-card">

        <h4>
            <i class="bi bi-megaphone"></i>
            Doctor Posts
        </h4>

        <?php if ($posts->num_rows == 0): ?>

            <div class="alert alert-info">
                No doctor posts available yet.
            </div>

        <?php endif; ?>

        <?php while ($p = $posts->fetch_assoc()): ?>

            <div class="mini-card mb-3">

                <h5>
                    <?= htmlspecialchars($p['title']) ?>
                </h5>

                <small>
                    By Dr. <?= htmlspecialchars($p['doctor_name'] ?? 'Doctor') ?>
                    -
                    <?= htmlspecialchars($p['created_at']) ?>
                </small>

                <hr>

                <p style="line-height:1.8;">
                    <?= nl2br(htmlspecialchars($p['post_content'])) ?>
                </p>

                <div class="alert alert-info mt-3">
                    <i class="bi bi-heart-pulse"></i>
                    Stay healthy and continue monitoring your glucose regularly.
                </div>

            </div>

        <?php endwhile; ?>

    </div>

    <?php include 'includes/mobile_nav.php'; ?>

</div>

<?php include 'includes/mobile_footer.php'; ?>