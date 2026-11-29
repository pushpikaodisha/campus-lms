<?php
require_once '../includes/config.php';
requireAdmin();

$pageTitle = 'Search Students';
$query = trim((string)($_GET['q'] ?? ''));
$results = [];

if ($query !== '') {
    $like = '%' . $query . '%';
    $stmt = $conn->prepare("
        SELECT id, nic, name, address, telephone, course
        FROM students
        WHERE nic LIKE ? OR name LIKE ? OR course LIKE ?
        ORDER BY name ASC
    ");
    $stmt->execute([$like, $like, $like]);
    $results = $stmt->fetchAll();
}

include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Search Students</h1>
    <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="search_student.php" class="row g-2">
            <div class="col-md-9">
                <input type="text" class="form-control" name="q" value="<?php echo e($query); ?>" placeholder="Search by NIC, student name, or course..." required>
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Search</button>
            </div>
        </form>
    </div>
</div>

<?php if ($query !== ''): ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        Results for "<strong><?php echo e($query); ?></strong>" (<?php echo count($results); ?>)
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>NIC</th>
                    <th>Name</th>
                    <th>Telephone</th>
                    <th>Course</th>
                    <th>Address</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($results)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No matching students found.</td></tr>
                <?php else: ?>
                    <?php foreach ($results as $student): ?>
                    <tr>
                        <td><?php echo e($student['nic']); ?></td>
                        <td><?php echo e($student['name']); ?></td>
                        <td><?php echo e($student['telephone']); ?></td>
                        <td><?php echo e($student['course']); ?></td>
                        <td><?php echo e($student['address']); ?></td>
                        <td class="text-end">
                            <a href="update_student.php?id=<?php echo (int)$student['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>
