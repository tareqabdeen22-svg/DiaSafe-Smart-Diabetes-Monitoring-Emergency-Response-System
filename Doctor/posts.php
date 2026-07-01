<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Doctor Posts';
$doctor_id = (int)$_SESSION['doctor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $post_content = trim($_POST['post_content'] ?? '');
    $status = $_POST['status'] ?? 'draft';

    if (!in_array($status, ['draft', 'published'], true)) {
        $status = 'draft';
    }

    if ($title === '' || $post_content === '') {
        set_flash('error', 'Title and post content are required.');
    } else {
        $stmt = $conn->prepare("
            INSERT INTO doctor_posts(doctor_id, title, post_content, status)
            VALUES(?,?,?,?)
        ");
        $stmt->bind_param("isss", $doctor_id, $title, $post_content, $status);
        $stmt->execute();

        set_flash('success', 'Post saved successfully.');
    }

    header('Location: posts.php');
    exit;
}

if (isset($_GET['delete'])) {
    $post_id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM doctor_posts WHERE post_id=? AND doctor_id=?");
    $stmt->bind_param("ii", $post_id, $doctor_id);
    $stmt->execute();

    set_flash('success', 'Post deleted successfully.');
    header('Location: posts.php');
    exit;
}

include 'includes/header.php';
include 'includes/sidebar.php';

$stmt = $conn->prepare("
    SELECT *
    FROM doctor_posts
    WHERE doctor_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$posts = $stmt->get_result();
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; show_flash(); ?>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="card card-soft form-card">
                <h5 class="fw-bold mb-3">Create Health Post</h5>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Post Title</label>
                        <input name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Post Content</label>
                        <textarea name="post_content" class="form-control" rows="5" required></textarea>
                        <small class="text-secondary">
                            This is prepared for the future feature where doctors publish short health posts to patients.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>

                    <button class="btn btn-primary">Save Post</button>
                </form>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card card-soft form-card">
                <h5 class="fw-bold mb-3">My Posts</h5>

                <?php if ($posts->num_rows === 0): ?>
                    <p class="text-secondary">No posts found.</p>
                <?php endif; ?>

                <?php while ($post = $posts->fetch_assoc()): ?>
                    <div class="border rounded-4 p-3 mb-3">
                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <h6 class="fw-bold mb-1"><?= e($post['title']) ?></h6>
                            <?php if ($post['status'] === 'published'): ?>
                                <span class="badge bg-success">Published</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Draft</span>
                            <?php endif; ?>
                        </div>

                        <p class="mb-2 mt-2"><?= nl2br(e($post['post_content'])) ?></p>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-secondary"><?= e($post['created_at']) ?></small>
                            <a href="posts.php?delete=<?= e($post['post_id']) ?>" onclick="return confirmDelete()" class="btn btn-sm btn-danger">
                                Delete
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
