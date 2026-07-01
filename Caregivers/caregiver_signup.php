<?php
session_start();

require_once 'config/db.php';
require_once 'includes/functions.php';

if (isset($_SESSION['caregiver_user_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? null;
    $date_of_birth = $_POST['date_of_birth'] ?: null;
    $relationship = trim($_POST['relationship'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (!in_array($gender, ['male', 'female'], true)) {
        $gender = null;
    }

    if ($name === '' || $email === '' || $password === '') {
        set_flash('error', 'Please fill all required fields');
        header('Location: caregiver_signup.php');
        exit;
    }

    $check = $conn->prepare("SELECT user_id FROM users WHERE email=? LIMIT 1");
    $check->bind_param("s", $email);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        set_flash('error', 'This email already exists');
        header('Location: caregiver_signup.php');
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users (name, email, password, role, phone, gender, date_of_birth)
        VALUES (?, ?, ?, 'caregiver', ?, ?, ?)
    ");
    $stmt->bind_param("ssssss", $name, $email, $hashed_password, $phone, $gender, $date_of_birth);
    $stmt->execute();

    $user_id = (int)$conn->insert_id;

    $stmt2 = $conn->prepare("
        INSERT INTO caregivers (user_id, relationship, address)
        VALUES (?, ?, ?)
    ");
    $stmt2->bind_param("iss", $user_id, $relationship, $address);
    $stmt2->execute();

    $_SESSION['caregiver_user_id'] = $user_id;
    $_SESSION['caregiver_name'] = $name;

    header('Location: dashboard.php');
    exit;
}

$page_title = 'Create Caregiver Account';
include 'includes/header.php';
show_flash();
?>

<div class="login-wrap px-3">
    <div class="card login-card p-4">
        <div class="text-center mb-4">
            <div class="brand-logo mx-auto mb-3">
                <i class="bi bi-person-heart"></i>
            </div>

            <h2 class="fw-bold mb-1">DiaSafe</h2>
            <p class="text-secondary mb-0">Create Caregiver Account</p>
        </div>

        <form method="post" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control form-control-lg" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control form-control-lg" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control form-control-lg" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control form-control-lg">
            </div>

            <div class="mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select form-select-lg">
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control form-control-lg">
            </div>

            <div class="mb-3">
                <label class="form-label">Relationship to Patient</label>
                <input type="text" name="relationship" class="form-control form-control-lg" placeholder="Father, Mother, Brother...">
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2"></textarea>
            </div>

            <button class="btn btn-primary btn-lg w-100">
                Create Account
            </button>
        </form>

        <div class="small text-center text-secondary mt-3">
            <a href="login.php">Already have an account?</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
