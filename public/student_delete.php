<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login();

if (!is_post()) {
    redirect('students.php');
}
csrf_check();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    flash('error', 'Invalid student.');
} else {
    $stmt = db()->prepare('DELETE FROM stud_profile WHERE id = ?');
    $stmt->execute([$id]);
    flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Student deleted.' : 'Student not found.');
}
redirect('students.php');
