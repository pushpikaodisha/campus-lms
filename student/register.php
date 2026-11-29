<?php
require_once '../includes/config.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? '../admin/dashboard.php' : 'profile.php');
}

$error = '';
$form = [
    'username' => '',
    'nic' => '',
    'name' => '',
    'telephone' => '',
    'course' => '',
    'address' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $_) {
        $form[$key] = trim((string)($_POST[$key] ?? ''));
    }
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please refresh and try again.';
    } elseif (in_array('', $form, true) || $password === '') {
        $error = 'All fields are required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $conn->beginTransaction();

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $userStmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
            $userStmt->execute([$form['username'], $hash]);
            $userId = (int)$conn->lastInsertId();

            $studentStmt = $conn->prepare("
                INSERT INTO students (nic, name, address, telephone, course, user_id)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $studentStmt->execute([
                $form['nic'],
                $form['name'],
                $form['address'],
                $form['telephone'],
                $form['course'],
                $userId,
            ]);

            $conn->commit();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $form['username'];
            $_SESSION['role'] = 'student';

            redirect('profile.php');
        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            $error = ($e->getCode() === '23000')
                ? 'Username or NIC is already registered.'
                : 'Registration failed. Please try again.';
        }
    }
}

$pageTitle = 'Student Registration';
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-4 text-center">Student Registration</h2>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo e($error); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo e($form['username']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nic" class="form-label">NIC Number</label>
                            <input type="text" class="form-control" id="nic" name="nic" value="<?php echo e($form['nic']); ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo e($form['name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="telephone" class="form-label">Telephone</label>
                            <input type="text" class="form-control" id="telephone" name="telephone" value="<?php echo e($form['telephone']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="course" class="form-label">Course</label>
                            <input type="text" class="form-control" id="course" name="course" value="<?php echo e($form['course']); ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2" required><?php echo e($form['address']); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" required>
                        </div>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary">Create Student Account</button>
                    </div>
                </form>
                <p class="text-center mt-3 mb-0 small">
                    Already registered? <a href="../login.php">Login here</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
