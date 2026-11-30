<?php
// Handles both "add student" (no ?id) and "update student" (?id=N).
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$student = ['stud_firstname' => '', 'stud_lastname' => '', 'stud_city' => ''];

if ($id !== null) {
    $stmt = db()->prepare('SELECT * FROM stud_profile WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        flash('error', 'Student not found.');
        redirect('students.php');
    }
    $student = $found;
}

$errors = [];
if (is_post()) {
    csrf_check();
    $student['stud_firstname'] = post_str('fname');
    $student['stud_lastname']  = post_str('lname');
    $student['stud_city']      = post_str('city');

    foreach (['stud_firstname' => 'First name', 'stud_lastname' => 'Last name', 'stud_city' => 'City'] as $k => $label) {
        if ($student[$k] === '') {
            $errors[] = "$label is required.";
        } elseif (mb_strlen($student[$k]) > 100) {
            $errors[] = "$label is too long (max 100).";
        }
    }

    if (!$errors) {
        $values = [$student['stud_firstname'], $student['stud_lastname'], $student['stud_city']];
        if ($id === null) {
            db()->prepare('INSERT INTO stud_profile (stud_firstname, stud_lastname, stud_city) VALUES (?, ?, ?)')
                ->execute($values);
            flash('success', 'Student added.');
        } else {
            db()->prepare('UPDATE stud_profile SET stud_firstname = ?, stud_lastname = ?, stud_city = ? WHERE id = ?')
                ->execute([...$values, $id]);
            flash('success', 'Student updated.');
        }
        redirect('students.php');
    }
}

page_header($id === null ? 'Add student' : 'Update student');
?>
<div class="card narrow">
    <h1><?= $id === null ? 'Add student' : 'Update student' ?></h1>
    <?php foreach ($errors as $err): ?><div class="flash error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post" class="stack">
        <?= csrf_field() ?>
        <label>First name <input type="text" name="fname" value="<?= e($student['stud_firstname']) ?>" required></label>
        <label>Last name <input type="text" name="lname" value="<?= e($student['stud_lastname']) ?>" required></label>
        <label>City <input type="text" name="city" value="<?= e($student['stud_city']) ?>" required></label>
        <div><button type="submit"><?= $id === null ? 'Add' : 'Update' ?></button>
        <a class="btn secondary" href="students.php">Cancel</a></div>
    </form>
</div>
<?php page_footer();
