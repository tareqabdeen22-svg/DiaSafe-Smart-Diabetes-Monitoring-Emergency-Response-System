<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT user_id, name, password, role FROM users WHERE email=? AND role='admin' LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = (int)$row['user_id'];
            $_SESSION['admin_name'] = $row['name'];
            header('Location: dashboard.php');
            exit;
        }
    }

    set_flash('error', 'Invalid admin email or password');
    header('Location: login.php');
    exit;
}

$page_title = 'Admin Login';
include 'includes/header.php';
show_flash();
?>

<div class="login-wrap px-3">
    <div class="card login-card p-4">
        <div class="text-center mb-4">
            <div class="brand-logo mx-auto mb-3">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <h2 class="fw-bold mb-1">DiaSafe</h2>
            <p class="text-secondary mb-0">Administrator Login</p>
        </div>

        <form method="post" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control form-control-lg" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control form-control-lg" required>
            </div>

            <button class="btn btn-primary btn-lg w-100">Login</button>
        </form>

        <div class="small text-center text-secondary mt-3">
            Default admin email: admin@diasafe.com
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
