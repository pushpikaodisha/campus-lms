<?php
require_once '../includes/config.php';
requireAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } elseif (isset($_POST['delete_id'])) {
        $delId = filter_input(INPUT_POST, 'delete_id', FILTER_VALIDATE_INT);
        if ($delId) {
            $stmt = $conn->prepare('DELETE FROM notices WHERE id = ?');
            $stmt->execute([$delId]);
            $success = 'Notice deleted.';
        }
    } else {
        $title = trim((string)($_POST['title'] ?? ''));
        $body = trim((string)($_POST['body'] ?? ''));
        if ($title === '' || $body === '') {
            $error = 'Title and message are required.';
        } else {
            $stmt = $conn->prepare('INSERT INTO notices (title, body, created_by) VALUES (?, ?, ?)');
            $stmt->execute([$title, $body, $_SESSION['user_id']]);
            $success = 'Notice published.';
        }
    }
}

$notices = $conn->query('SELECT id, title, body, created_at FROM notices ORDER BY created_at DESC LIMIT 20')->fetchAll();
$pageTitle = 'Campus Notices';
include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Campus Notices</h1>
    <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Publish New Notice</div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Message</label>
                        <textarea class="form-control" id="body" name="body" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Publish Notice</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Published Notices</div>
            <div class="card-body">
                <?php if (empty($notices)): ?>
                    <p class="text-muted mb-0">No notices published yet.</p>
                <?php else: ?>
                    <?php foreach ($notices as $notice): ?>
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h6 class="mb-1"><?php echo e($notice['title']); ?></h6>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                                    <input type="hidden" name="delete_id" value="<?php echo (int)$notice['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                </form>
                            </div>
                            <p class="mb-1 text-muted small"><?php echo e($notice['created_at']); ?></p>
                            <p class="mb-0"><?php echo nl2br(e($notice['body'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
