<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'patient';
    $phone = trim($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? null;
    $date_of_birth = $_POST['date_of_birth'] ?: null;

    if (!in_array($role, ['admin','patient','doctor','caregiver'], true)) {
        $role = 'patient';
    }

    if (!in_array($gender, ['male','female'], true)) {
        $gender = null;
    }

    if ($action === 'add') {
        $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users(name,email,password,role,phone,gender,date_of_birth) VALUES(?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssss', $name, $email, $password, $role, $phone, $gender, $date_of_birth);
        $stmt->execute();
        set_flash('success', 'User added successfully');
    } elseif ($action === 'edit') {
        $id = (int)$_POST['user_id'];

        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=?, role=?, phone=?, gender=?, date_of_birth=? WHERE user_id=?");
            $stmt->bind_param('sssssssi', $name, $email, $password, $role, $phone, $gender, $date_of_birth, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=?, phone=?, gender=?, date_of_birth=? WHERE user_id=?");
            $stmt->bind_param('ssssssi', $name, $email, $role, $phone, $gender, $date_of_birth, $id);
        }

        $stmt->execute();
        set_flash('success', 'User updated successfully');
    }

    header('Location: users.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    if ($id !== (int)$_SESSION['admin_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            set_flash('success', 'User deleted successfully');
        } else {
            set_flash('error', 'Cannot delete this user because it is linked with patients, readings, feedback, or other records.');
        }
    }

    header('Location: users.php');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$res = $conn->query("SELECT * FROM users ORDER BY user_id DESC");

$page_title = 'Users';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <?php include 'includes/topbar.php'; show_flash(); ?>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="card card-soft form-card">
                <h5 class="fw-bold mb-3"><?= $edit ? 'Edit User' : 'Add User' ?></h5>

                <form method="post">
                    <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
                    <?php if ($edit): ?>
                        <input type="hidden" name="user_id" value="<?= e($edit['user_id']) ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input class="form-control" name="name" required value="<?= e($edit['name'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required value="<?= e($edit['email'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Password <?= $edit ? '<small class="text-secondary">(leave blank to keep old)</small>' : '' ?>
                        </label>
                        <input type="password" class="form-control" name="password" <?= $edit ? '' : 'required' ?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role">
                            <?php foreach (['admin','patient','doctor','caregiver'] as $r): ?>
                                <option value="<?= $r ?>" <?= (($edit['role'] ?? '') === $r) ? 'selected' : '' ?>>
                                    <?= ucfirst($r) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input class="form-control" name="phone" value="<?= e($edit['phone'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <select class="form-select" name="gender">
                            <option value="">Not selected</option>
                            <option value="male" <?= (($edit['gender'] ?? '') === 'male') ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= (($edit['gender'] ?? '') === 'female') ? 'selected' : '' ?>>Female</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" name="date_of_birth" value="<?= e($edit['date_of_birth'] ?? '') ?>">
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary"><?= $edit ? 'Update' : 'Save' ?></button>
                        <?php if ($edit): ?>
                            <a href="users.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card card-soft form-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle data-table nowrap w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= e($row['user_id']) ?></td>
                                    <td><?= e($row['name']) ?></td>
                                    <td><?= e($row['email']) ?></td>
                                    <td><span class="badge text-bg-info"><?= e($row['role']) ?></span></td>
                                    <td><?= e($row['phone'] ?? '-') ?></td>
                                    <td><?= e($row['gender'] ?? '-') ?></td>
                                    <td><?= e($row['created_at']) ?></td>
                                    <td>
                                        <a class="btn btn-sm btn-warning" href="users.php?edit=<?= e($row['user_id']) ?>">Edit</a>
                                        <a class="btn btn-sm btn-danger" onclick="return confirmDelete()" href="users.php?delete=<?= e($row['user_id']) ?>">Delete</a>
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
