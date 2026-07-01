<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

/* =========================
   APPROVE / REJECT PATIENT
========================= */
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $conn->prepare("UPDATE patients SET patient_approval_status='approved', approval_notes=NULL WHERE patient_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    set_flash('success', 'Patient approved successfully');
    header("Location: patients.php");
    exit;
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $conn->prepare("UPDATE patients SET patient_approval_status='rejected' WHERE patient_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    set_flash('success', 'Patient rejected successfully');
    header("Location: patients.php");
    exit;
}

/* =========================
   ADD / EDIT PATIENT
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $user_id = (int)($_POST['user_id'] ?? 0);
    $doctor_id = ($_POST['doctor_id'] !== '') ? (int)$_POST['doctor_id'] : null;
    $caregiver_user_id = ($_POST['caregiver_user_id'] !== '') ? (int)$_POST['caregiver_user_id'] : null;
    $age = ($_POST['age'] !== '') ? (int)$_POST['age'] : null;

    $medical_info = trim($_POST['medical_info'] ?? '');
    $emergency_contact_name = trim($_POST['emergency_contact_name'] ?? '');
    $emergency_contact_phone = trim($_POST['emergency_contact_phone'] ?? '');
    $approval_notes = trim($_POST['approval_notes'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $patient_approval_status = $_POST['patient_approval_status'] ?? 'pending';

    if ($action === 'add') {
        $stmt = $conn->prepare("
            INSERT INTO patients
            (user_id, doctor_id, caregiver_user_id, age, medical_info, emergency_contact_name, emergency_contact_phone, patient_approval_status, approval_notes, address)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "iiiissssss",
            $user_id,
            $doctor_id,
            $caregiver_user_id,
            $age,
            $medical_info,
            $emergency_contact_name,
            $emergency_contact_phone,
            $patient_approval_status,
            $approval_notes,
            $address
        );
        $stmt->execute();
        set_flash('success', 'Patient added successfully');
    }

    if ($action === 'edit') {
        $patient_id = (int)($_POST['patient_id'] ?? 0);

        $stmt = $conn->prepare("
            UPDATE patients SET
                user_id=?,
                doctor_id=?,
                caregiver_user_id=?,
                age=?,
                medical_info=?,
                emergency_contact_name=?,
                emergency_contact_phone=?,
                patient_approval_status=?,
                approval_notes=?,
                address=?
            WHERE patient_id=?
        ");
        $stmt->bind_param(
            "iiiissssssi",
            $user_id,
            $doctor_id,
            $caregiver_user_id,
            $age,
            $medical_info,
            $emergency_contact_name,
            $emergency_contact_phone,
            $patient_approval_status,
            $approval_notes,
            $address,
            $patient_id
        );
        $stmt->execute();
        set_flash('success', 'Patient updated successfully');
    }

    header("Location: patients.php");
    exit;
}

/* =========================
   DELETE PATIENT
========================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM patients WHERE patient_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    set_flash('success', 'Patient deleted successfully');
    header("Location: patients.php");
    exit;
}

/* =========================
   EDIT DATA
========================= */
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM patients WHERE patient_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit_result = $stmt->get_result();

    if ($edit_result && $edit_result->num_rows > 0) {
        $edit = $edit_result->fetch_assoc();
    }
}

/* =========================
   USERS OPTIONS
========================= */
$users = $conn->query("SELECT user_id, name, role FROM users ORDER BY name ASC");
$userOptions = [];
while ($u = $users->fetch_assoc()) {
    $userOptions[] = $u;
}

/* =========================
   FILTER
========================= */
$where = "";
$params = [];
$types = "";

if (isset($_GET['status']) && in_array($_GET['status'], ['pending', 'approved', 'rejected'], true)) {
    $where = "WHERE p.patient_approval_status = ?";
    $params[] = $_GET['status'];
    $types .= "s";
}

/* =========================
   PATIENTS LIST
========================= */
$sql = "
    SELECT 
        p.*,
        u.name AS patient_name,
        u.email AS patient_email,
        u.phone AS patient_phone,
        d.name AS doctor_name,
        c.name AS caregiver_name
    FROM patients p
    LEFT JOIN users u ON p.user_id = u.user_id
    LEFT JOIN users d ON p.doctor_id = d.user_id
    LEFT JOIN users c ON p.caregiver_user_id = c.user_id
    $where
    ORDER BY p.patient_id DESC
";

if ($params) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query($sql);
}

$page_title = "Patients";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; ?>
    <?php show_flash(); ?>

    <div class="row g-4">

        <div class="col-12 col-xl-4">
            <div class="card card-soft form-card">
                <h5 class="fw-bold mb-3"><?= $edit ? 'Edit Patient' : 'Add Patient' ?></h5>

                <form method="post">
                    <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
                    <?php if ($edit): ?>
                        <input type="hidden" name="patient_id" value="<?= e($edit['patient_id']) ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Patient User</label>
                        <select class="form-select" name="user_id" required>
                            <option value="">Select Patient User</option>
                            <?php foreach ($userOptions as $u): ?>
                                <?php if ($u['role'] !== 'patient') continue; ?>
                                <option value="<?= e($u['user_id']) ?>" <?= (($edit['user_id'] ?? '') == $u['user_id']) ? 'selected' : '' ?>>
                                    <?= e($u['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Doctor</label>
                        <select class="form-select" name="doctor_id">
                            <option value="">No Doctor</option>
                            <?php foreach ($userOptions as $u): ?>
                                <?php if ($u['role'] !== 'doctor') continue; ?>
                                <option value="<?= e($u['user_id']) ?>" <?= (($edit['doctor_id'] ?? '') == $u['user_id']) ? 'selected' : '' ?>>
                                    <?= e($u['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Caregiver</label>
                        <select class="form-select" name="caregiver_user_id">
                            <option value="">No Caregiver</option>
                            <?php foreach ($userOptions as $u): ?>
                                <?php if ($u['role'] !== 'caregiver') continue; ?>
                                <option value="<?= e($u['user_id']) ?>" <?= (($edit['caregiver_user_id'] ?? '') == $u['user_id']) ? 'selected' : '' ?>>
                                    <?= e($u['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" class="form-control" name="age" value="<?= e($edit['age'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Medical Info</label>
                        <textarea class="form-control" name="medical_info" rows="3"><?= e($edit['medical_info'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Emergency Contact Name</label>
                        <input type="text" class="form-control" name="emergency_contact_name" value="<?= e($edit['emergency_contact_name'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Emergency Contact Phone</label>
                        <input type="text" class="form-control" name="emergency_contact_phone" value="<?= e($edit['emergency_contact_phone'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="2"><?= e($edit['address'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Approval Status</label>
                        <select class="form-select" name="patient_approval_status">
                            <?php foreach (['pending','approved','rejected'] as $st): ?>
                                <option value="<?= $st ?>" <?= (($edit['patient_approval_status'] ?? 'pending') == $st) ? 'selected' : '' ?>>
                                    <?= ucfirst($st) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Approval Notes</label>
                        <textarea class="form-control" name="approval_notes" rows="2"><?= e($edit['approval_notes'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary"><?= $edit ? 'Update Patient' : 'Save Patient' ?></button>
                        <?php if ($edit): ?>
                            <a href="patients.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card card-soft form-card">

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h5 class="fw-bold mb-0">Patients List</h5>

                    <div class="btn-group">
                        <a href="patients.php" class="btn btn-sm btn-outline-primary">All</a>
                        <a href="patients.php?status=pending" class="btn btn-sm btn-outline-warning">Pending</a>
                        <a href="patients.php?status=approved" class="btn btn-sm btn-outline-success">Approved</a>
                        <a href="patients.php?status=rejected" class="btn btn-sm btn-outline-danger">Rejected</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle data-table nowrap w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Email</th>
                                <th>Doctor</th>
                                <th>Caregiver</th>
                                <th>Age</th>
                                <th>Status</th>
                                <th>ID Image</th>
                                <th>Medical Report</th>
                                <th>Approval</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= e($row['patient_id']) ?></td>
                                    <td><?= e($row['patient_name']) ?></td>
                                    <td><?= e($row['patient_email']) ?></td>
                                    <td><?= e($row['doctor_name'] ?? '-') ?></td>
                                    <td><?= e($row['caregiver_name'] ?? '-') ?></td>
                                    <td><?= e($row['age'] ?? '-') ?></td>

                                    <td>
                                        <?php if ($row['patient_approval_status'] == 'approved'): ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php elseif ($row['patient_approval_status'] == 'rejected'): ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($row['id_image'])): ?>
                                            <a class="btn btn-sm btn-outline-info" href="../mobile/uploads/ids/<?= e($row['id_image']) ?>" target="_blank">View ID</a>
                                        <?php else: ?>
                                            <span class="text-muted">No ID</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($row['medical_report'])): ?>
                                            <a class="btn btn-sm btn-outline-info" href="../mobile/uploads/reports/<?= e($row['medical_report']) ?>" target="_blank">View Report</a>
                                        <?php else: ?>
                                            <span class="text-muted">No Report</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ($row['patient_approval_status'] == 'pending'): ?>
                                            <a href="patients.php?approve=<?= e($row['patient_id']) ?>" onclick="return confirm('Approve this patient?')" class="btn btn-sm btn-success">Approve</a>
                                            <a href="patients.php?reject=<?= e($row['patient_id']) ?>" onclick="return confirm('Reject this patient?')" class="btn btn-sm btn-danger">Reject</a>
                                        <?php else: ?>
                                            <span class="text-muted">Done</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a class="btn btn-sm btn-warning" href="patients.php?edit=<?= e($row['patient_id']) ?>">Edit</a>
                                        <a class="btn btn-sm btn-danger" onclick="return confirmDelete()" href="patients.php?delete=<?= e($row['patient_id']) ?>">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
