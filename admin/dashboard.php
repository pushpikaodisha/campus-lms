<?php
require_once '../includes/config.php';
requireAdmin();

$pageTitle = 'Admin Dashboard';

$totalStudents = (int)$conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalCourses = (int)$conn->query("SELECT COUNT(DISTINCT course) FROM students")->fetchColumn();
$recentStudents = $conn->query("
    SELECT s.id, s.nic, s.name, s.telephone, s.course, s.created_at, u.username
    FROM students s
    LEFT JOIN users u ON u.id = s.user_id
    ORDER BY s.created_at DESC
    LIMIT 20
")->fetchAll();
$courseStats = $conn->query("
    SELECT course, COUNT(*) AS student_count
    FROM students
    GROUP BY course
    ORDER BY student_count DESC
")->fetchAll();

$flashSuccess = $_SESSION['flash_success'] ?? '';
$flashError = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

include '../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Admin Dashboard</h1>
    <div class="d-flex flex-wrap gap-2">
        <a href="notices.php" class="btn btn-outline-secondary">
            <i class="fas fa-bullhorn me-1"></i>Notices
        </a>
        <a href="export_students.php" class="btn btn-outline-success">
            <i class="fas fa-file-csv me-1"></i>Export CSV
        </a>
        <a href="search_student.php" class="btn btn-outline-primary">
            <i class="fas fa-search me-1"></i>Search Students
        </a>
    </div>
</div>

<?php if ($flashSuccess): ?>
    <div class="alert alert-success alert-dismissible fade show"><?php echo e($flashSuccess); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($flashError): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?php echo e($flashError); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Students</div>
                <div class="fs-2 fw-bold text-primary"><?php echo $totalStudents; ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Active Courses</div>
                <div class="fs-2 fw-bold text-success"><?php echo $totalCourses; ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Signed In As</div>
                <div class="fs-5 fw-semibold mt-1"><?php echo e($_SESSION['username']); ?> <span class="badge bg-primary">Admin</span></div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($courseStats)): ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Students by Course</div>
    <div class="card-body d-flex flex-wrap gap-2">
        <?php foreach ($courseStats as $stat): ?>
            <span class="badge rounded-pill text-bg-light border px-3 py-2">
                <?php echo e($stat['course']); ?>: <strong><?php echo (int)$stat['student_count']; ?></strong>
            </span>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Registered Students</span>
        <span class="text-muted small">Showing latest <?php echo count($recentStudents); ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>NIC</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Telephone</th>
                    <th>Course</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentStudents)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No students registered yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentStudents as $student): ?>
                    <tr>
                        <td><?php echo e($student['nic']); ?></td>
                        <td><?php echo e($student['name']); ?></td>
                        <td><?php echo e($student['username'] ?? '-'); ?></td>
                        <td><?php echo e($student['telephone']); ?></td>
                        <td><span class="badge text-bg-secondary"><?php echo e($student['course']); ?></span></td>
                        <td class="text-end">
                            <a href="update_student.php?id=<?php echo (int)$student['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" action="delete_student.php" class="d-inline js-confirm-delete">
                                <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                                <input type="hidden" name="id" value="<?php echo (int)$student['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
