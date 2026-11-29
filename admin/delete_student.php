<?php
require_once '../includes/config.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $_SESSION['flash_error'] = 'Invalid security token.';
    redirect('dashboard.php');
}

$studentId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$studentId) {
    $_SESSION['flash_error'] = 'Invalid student ID.';
    redirect('dashboard.php');
}

try {
    $conn->beginTransaction();
    $stmt = $conn->prepare("SELECT user_id FROM students WHERE id = ? LIMIT 1");
    $stmt->execute([$studentId]);
    $student = $stmt->fetch();

    if ($student) {
        if (!empty($student['user_id'])) {
            $delUser = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
            $delUser->execute([(int)$student['user_id']]);
        } else {
            $delStudent = $conn->prepare("DELETE FROM students WHERE id = ?");
            $delStudent->execute([$studentId]);
        }
        $_SESSION['flash_success'] = 'Student record deleted.';
    } else {
        $_SESSION['flash_error'] = 'Student record not found.';
    }
    $conn->commit();
} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log('Delete student error: ' . $e->getMessage());
    $_SESSION['flash_error'] = 'Unable to delete student record.';
}

redirect('dashboard.php');
