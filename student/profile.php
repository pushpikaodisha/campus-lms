<?php
require_once '../includes/config.php';
requireLogin();

if (isAdmin()) {
    redirect('../admin/dashboard.php');
}

$stmt = $conn->prepare("SELECT id, nic, name, address, telephone, course, created_at FROM students WHERE user_id = ? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();
$notices = $conn->query("SELECT title, body, created_at FROM notices ORDER BY created_at DESC LIMIT 5")->fetchAll();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $student) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } else {
        $address = trim((string)($_POST['address'] ?? ''));
        $telephone = trim((string)($_POST['telephone'] ?? ''));

        if ($address === '' || $telephone === '') {
            $error = 'Address and telephone are required.';
        } else {
            $update = $conn->prepare("UPDATE students SET address = ?, telephone = ? WHERE user_id = ?");
            $update->execute([$address, $telephone, $_SESSION['user_id']]);
            $student['address'] = $address;
            $student['telephone'] = $telephone;
            $success = 'Contact information updated.';
        }
    }
}

$pageTitle = 'My Profile';
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Student Profile</span>
                <div class="d-flex gap-2">
                    <a href="id_card.php" class="btn btn-sm btn-outline-secondary">ID Card</a>
                    <a href="change_password.php" class="btn btn-sm btn-outline-primary">Change Password</a>
                </div>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo e($success); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo e($error); ?></div>
                <?php endif; ?>

                <?php if (!$student): ?>
                    <p class="text-muted mb-0">No student profile is linked to this account.</p>
                <?php else: ?>
                    <dl class="row mb-4">
                        <dt class="col-sm-4">Username</dt>
                        <dd class="col-sm-8"><?php echo e($_SESSION['username']); ?></dd>
                        <dt class="col-sm-4">Full Name</dt>
                        <dd class="col-sm-8"><?php echo e($student['name']); ?></dd>
                        <dt class="col-sm-4">NIC Number</dt>
                        <dd class="col-sm-8"><?php echo e($student['nic']); ?></dd>
                        <dt class="col-sm-4">Course</dt>
                        <dd class="col-sm-8"><span class="badge text-bg-primary"><?php echo e($student['course']); ?></span></dd>
                    </dl>
                    <hr>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                        <div class="mb-3">
                            <label for="telephone" class="form-label">Telephone</label>
                            <input type="text" class="form-control" id="telephone" name="telephone" value="<?php echo e($student['telephone']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required><?php echo e($student['address']); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Contact Info</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <?php if (!empty($notices)): ?>
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white fw-semibold"><i class="fas fa-bullhorn me-2 text-primary"></i>Campus Notices</div>
            <div class="card-body">
                <?php foreach ($notices as $notice): ?>
                    <div class="border-bottom pb-2 mb-2">
                        <strong><?php echo e($notice['title']); ?></strong>
                        <div class="text-muted small"><?php echo e($notice['created_at']); ?></div>
                        <p class="mb-0 small"><?php echo nl2br(e($notice['body'])); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
