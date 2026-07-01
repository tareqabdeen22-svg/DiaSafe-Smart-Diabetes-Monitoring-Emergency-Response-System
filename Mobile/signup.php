<?php
session_start();
require_once 'config/db.php';

$error = "";

function upload_file($file, $folder, $allowed_extensions) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $original_name = $file['name'];
    $tmp_name = $file['tmp_name'];
    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed_extensions, true)) {
        return false;
    }

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $new_name = time() . '_' . rand(1000, 9999) . '.' . $extension;
    $destination = $folder . $new_name;

    if (move_uploaded_file($tmp_name, $destination)) {
        return $new_name;
    }

    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? null;
    $date_of_birth = $_POST['date_of_birth'] ?: null;
    $age = ($_POST['age'] !== '') ? (int)$_POST['age'] : null;
    $medical_info = trim($_POST['medical_info'] ?? '');
    $emergency_contact_name = trim($_POST['emergency_contact_name'] ?? '');
    $emergency_contact_phone = trim($_POST['emergency_contact_phone'] ?? '');
    $caregiver_email = trim($_POST['caregiver_email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $caregiver_user_id = null;

    if (!in_array($gender, ['male','female'], true)) {
        $gender = null;
    }

    if ($name === '' || $email === '' || $password === '') {
        $error = "Please fill all required fields.";
    } elseif (!isset($_FILES['id_image']) || $_FILES['id_image']['error'] !== UPLOAD_ERR_OK) {
        $error = "Please upload your ID picture.";
    } elseif (!isset($_FILES['medical_report']) || $_FILES['medical_report']['error'] !== UPLOAD_ERR_OK) {
        $error = "Please upload your medical report.";
    } else {
        $check = $conn->prepare("SELECT user_id FROM users WHERE email=? LIMIT 1");
        $check->bind_param("s", $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $error = "This email already exists.";
        }

        if ($error === '' && $caregiver_email !== '') {
            $caregiverStmt = $conn->prepare("
                SELECT user_id
                FROM users
                WHERE email=? AND role='caregiver'
                LIMIT 1
            ");
            $caregiverStmt->bind_param("s", $caregiver_email);
            $caregiverStmt->execute();
            $caregiverResult = $caregiverStmt->get_result();

            if ($caregiverResult->num_rows > 0) {
                $caregiver = $caregiverResult->fetch_assoc();
                $caregiver_user_id = (int)$caregiver['user_id'];
            } else {
                $error = "Caregiver email was not found.";
            }
        }

        if ($error === '') {
            $id_image = upload_file($_FILES['id_image'], 'uploads/ids/', ['jpg','jpeg','png']);
            $medical_report = upload_file($_FILES['medical_report'], 'uploads/reports/', ['jpg','jpeg','png','pdf']);

            if ($id_image === false) {
                $error = "ID picture must be JPG, JPEG, or PNG.";
            } elseif ($medical_report === false) {
                $error = "Medical report must be JPG, JPEG, PNG, or PDF.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("
                    INSERT INTO users(name,email,password,role,phone,gender,date_of_birth)
                    VALUES(?, ?, ?, 'patient', ?, ?, ?)
                ");
                $stmt->bind_param("ssssss", $name, $email, $hashed_password, $phone, $gender, $date_of_birth);
                $stmt->execute();

                $user_id = (int)$conn->insert_id;

                $stmt2 = $conn->prepare("
                    INSERT INTO patients
                    (user_id, caregiver_user_id, age, medical_info, emergency_contact_name, emergency_contact_phone, id_image, medical_report, patient_approval_status, address)
                    VALUES
                    (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)
                ");

                $stmt2->bind_param(
                    "iiissssss",
                    $user_id,
                    $caregiver_user_id,
                    $age,
                    $medical_info,
                    $emergency_contact_name,
                    $emergency_contact_phone,
                    $id_image,
                    $medical_report,
                    $address
                );

                $stmt2->execute();

                $_SESSION['mobile_user_id'] = $user_id;
                $_SESSION['mobile_name'] = $name;
                $_SESSION['mobile_role'] = 'patient';

                header("Location: pending_approval.php");
                exit;
            }
        }
    }
}

$page_title = "Patient Signup";
include 'includes/mobile_header.php';
?>

<div class="mobile-screen">
    <div class="auth-wrapper">
        <div class="text-center mb-4">
            <img src="assets/img/logo.png" class="auth-logo" alt="DiaSafe Logo">
            <h3 class="fw-bold">Create Patient Account</h3>
            <p class="text-muted">Upload your ID and medical report for approval</p>
        </div>

        <div class="auth-card">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" autocomplete="off">
                <div class="mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Caregiver Email</label>
                    <input type="email" name="caregiver_email" class="form-control" placeholder="caregiver@diasafe.com">
                    <small class="text-muted">Optional. Enter caregiver email if available.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select">
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Medical Information</label>
                    <textarea name="medical_info" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Emergency Contact Name</label>
                    <input type="text" name="emergency_contact_name" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Emergency Contact Phone</label>
                    <input type="text" name="emergency_contact_phone" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">ID Picture *</label>
                    <input type="file" name="id_image" class="form-control" accept=".jpg,.jpeg,.png" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Medical Report *</label>
                    <input type="file" name="medical_report" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                </div>

                <button class="btn btn-mobile mb-3">Submit for Approval</button>

                <a href="login.php" class="btn btn-outline-mobile">Already have an account?</a>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/mobile_footer.php'; ?>
