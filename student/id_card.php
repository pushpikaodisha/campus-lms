<?php
require_once '../includes/config.php';
requireLogin();

if (isAdmin()) {
    redirect('../admin/dashboard.php');
}

$stmt = $conn->prepare('SELECT id, nic, name, telephone, course, created_at FROM students WHERE user_id = ? LIMIT 1');
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

$pageTitle = 'Student ID Card';
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
            <a href="profile.php" class="btn btn-outline-secondary btn-sm">&larr; Back to Profile</a>
            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                <i class="fas fa-print me-1"></i>Print ID Card
            </button>
        </div>

        <?php if (!$student): ?>
            <div class="alert alert-warning">Student record not found.</div>
        <?php else: ?>
            <div class="card border-primary shadow id-card-print">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h2 class="h5 mb-0"><i class="fas fa-graduation-cap me-2"></i><?php echo e(APP_NAME); ?></h2>
                    <small>Official Student Identity Card</small>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 72px; height: 72px;">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                        <h3 class="h5 mt-2 mb-0"><?php echo e($student['name']); ?></h3>
                        <span class="badge text-bg-primary mt-1"><?php echo e($student['course']); ?></span>
                    </div>
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-muted">Student ID</dt>
                        <dd class="col-7 fw-semibold">STU-<?php echo str_pad((string)$student['id'], 4, '0', STR_PAD_LEFT); ?></dd>
                        <dt class="col-5 text-muted">NIC Number</dt>
                        <dd class="col-7"><?php echo e($student['nic']); ?></dd>
                        <dt class="col-5 text-muted">Telephone</dt>
                        <dd class="col-7"><?php echo e($student['telephone']); ?></dd>
                        <dt class="col-5 text-muted">Issued</dt>
                        <dd class="col-7"><?php echo e(date('M Y', strtotime($student['created_at']))); ?></dd>
                    </dl>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
