<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$emp = ['fname' => '', 'lname' => '', 'rate' => '', 'status' => EMPLOYEE_STATUSES[0], 'department' => EMPLOYEE_DEPARTMENTS[0]];
$errors = [];

if (is_post()) {
    csrf_check();
    foreach (array_keys($emp) as $k) {
        $emp[$k] = post_str($k);
    }

    if ($emp['fname'] === '' || mb_strlen($emp['fname']) > 100) {
        $errors[] = 'First name is required (max 100 characters).';
    }
    if ($emp['lname'] === '' || mb_strlen($emp['lname']) > 100) {
        $errors[] = 'Last name is required (max 100 characters).';
    }
    if (!is_numeric($emp['rate']) || (float) $emp['rate'] < 0) {
        $errors[] = 'Rate must be a number of 0 or more.';
    }
    if (!in_array($emp['status'], EMPLOYEE_STATUSES, true)) {
        $errors[] = 'Invalid status.';
    }
    if (!in_array($emp['department'], EMPLOYEE_DEPARTMENTS, true)) {
        $errors[] = 'Invalid department.';
    }

    if (!$errors) {
        db()->prepare(
            'INSERT INTO emp_profile (emp_firstname, emp_lastname, emp_rate, emp_status, emp_department)
             VALUES (?, ?, ?, ?, ?)'
        )->execute([$emp['fname'], $emp['lname'], (float) $emp['rate'], $emp['status'], $emp['department']]);
        flash('success', 'Employee added.');
        redirect('employees.php');
    }
}

page_header('Add employee');
?>
<div class="card narrow">
    <h1>Add employee</h1>
    <?php foreach ($errors as $err): ?><div class="flash error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post" class="stack">
        <?= csrf_field() ?>
        <label>First name <input type="text" name="fname" value="<?= e($emp['fname']) ?>" required></label>
        <label>Last name <input type="text" name="lname" value="<?= e($emp['lname']) ?>" required></label>
        <label>Rate <input type="number" name="rate" min="0" step="0.01" value="<?= e($emp['rate']) ?>" required></label>
        <label>Status
            <select name="status">
                <?php foreach (EMPLOYEE_STATUSES as $s): ?>
                    <option <?= $s === $emp['status'] ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Department
            <select name="department">
                <?php foreach (EMPLOYEE_DEPARTMENTS as $d): ?>
                    <option <?= $d === $emp['department'] ? 'selected' : '' ?>><?= e($d) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div><button type="submit">Add</button> <a class="btn secondary" href="employees.php">Cancel</a></div>
    </form>
</div>
<?php page_footer();
