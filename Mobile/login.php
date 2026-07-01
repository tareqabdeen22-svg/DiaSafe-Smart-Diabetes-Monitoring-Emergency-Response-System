<?php
session_start();
require_once 'config/db.php';

$error = "";

if (isset($_SESSION['mobile_user_id'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT user_id, name, password, role FROM users WHERE email=? AND role='patient' LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['mobile_user_id'] = (int)$user['user_id'];
            $_SESSION['mobile_name'] = $user['name'];
            $_SESSION['mobile_role'] = $user['role'];

            $stmt2 = $conn->prepare("SELECT patient_approval_status FROM patients WHERE user_id=? LIMIT 1");
            $stmt2->bind_param("i", $user['user_id']);
            $stmt2->execute();
            $patient = $stmt2->get_result()->fetch_assoc();

            if (!$patient || $patient['patient_approval_status'] !== 'approved') {
                header("Location: pending_approval.php");
                exit;
            }

            header("Location: dashboard.php");
            exit;
        }
    }

    $error = "Wrong email or password";
}

$page_title = "Login";
include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="auth-wrapper">
        <div class="text-center mb-4">
            <img src="assets/img/logo.png" class="auth-logo" alt="DiaSafe Logo">
            <h3 class="fw-bold">Welcome Back</h3>
            <p class="text-muted">Login to continue monitoring your health</p>
        </div>

        <div class="auth-card">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required placeholder="example@email.com">
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Enter password">
                </div>

                <button class="btn btn-mobile mb-3">Login</button>

                <a href="signup.php" class="btn btn-outline-mobile">
                    Create New Account
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/mobile_footer.php'; ?>
