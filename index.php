<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin/dashboard.php' : 'student/profile.php');
}
?>

<?php include 'includes/header.php'; ?>
<div class="jumbotron bg-light p-5 text-center">
    <h1 class="display-4">Welcome to Campus LMS</h1>
    <p class="lead">Private Campus Management System</p>
    <hr class="my-4">
    <p>Manage student information efficiently with our comprehensive system.</p>
    <div class="mt-4">
        <a href="login.php" class="btn btn-primary btn-lg mr-3">Login</a>
        <a href="student/register.php" class="btn btn-success btn-lg">Register as Student</a>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-user-graduate fa-3x mb-3 text-primary"></i>
                <h3>Student Management</h3>
                <p>Register, update, and manage student information with ease.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-search fa-3x mb-3 text-success"></i>
                <h3>Search Students</h3>
                <p>Quickly find student information using NIC or name.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-shield-alt fa-3x mb-3 text-warning"></i>
                <h3>Secure Access</h3>
                <p>Role-based access control for administrators and students.</p>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>