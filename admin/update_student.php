<?php
require_once '../includes/config.php';
requireAdmin();

$studentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$studentId) {
    redirect('dashboard.php');
}

$stmt = $conn->prepare("SELECT id, nic, name, address, telephone, course FROM students WHERE id = ? LIMIT 1");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    $_SESSION['flash_error'] = 'Student record not found.';
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $nic = trim((string)($_POST['nic'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $address = trim((string)($_POST['address'] ?? ''));
        $telephone = trim((string)($_POST['telephone'] ?? ''));
        $course = trim((string)($_POST['course'] ?? ''));

        if ($nic === '' || $name === '' || $address === '' || $telephone === '' || $course === '') {
            $error = 'All fields are required.';
        } else {
            try {
                $update = $conn->prepare("
                    UPDATE students
                    SET nic = ?, name = ?, address = ?, telephone = ?, course = ?
                    WHERE id = ?
                ");
                $update->execute([$nic, $name, $address, $telephone, $course, $studentId]);
                $_SESSION['flash_success'] = 'Student details updated successfully.';
                redirect('dashboard.php');
            } catch (PDOException $e) {
                $error = ($e->getCode() === '23000')
                    ? 'A student with this NIC already exists.'
                    : 'Unable to update student record.';
            }
        }

        $student = array_merge($student, compact('nic', 'name', 'address', 'telephone', 'course'));
    }
}

$pageTitle = 'Update Student';
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Update Student</div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo e($error); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                    <div class="mb-3">
                        <label for="nic" class="form-label">NIC</label>
                        <input type="text" class="form-control" id="nic" name="nic" value="<?php echo e($student['nic']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo e($student['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="telephone" class="form-label">Telephone</label>
                        <input type="text" class="form-control" id="telephone" name="telephone" value="<?php echo e($student['telephone']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="course" class="form-label">Course</label>
                        <input type="text" class="form-control" id="course" name="course" value="<?php echo e($student['course']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required><?php echo e($student['address']); ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
