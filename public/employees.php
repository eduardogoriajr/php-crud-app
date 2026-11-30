<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$employees = db()->query('SELECT * FROM emp_profile ORDER BY emp_id')->fetchAll();

page_header('Employees');
?>
<div class="card">
    <h1>Employees</h1>
    <p><a class="btn" href="employee_form.php">+ Add employee</a></p>
    <?php if (!$employees): ?>
        <p>No employees yet.</p>
    <?php else: ?>
    <table>
        <tr><th>ID</th><th>First name</th><th>Last name</th><th>Rate</th><th>Status</th><th>Department</th></tr>
        <?php foreach ($employees as $emp): ?>
        <tr>
            <td><?= e($emp['emp_id']) ?></td>
            <td><?= e($emp['emp_firstname']) ?></td>
            <td><?= e($emp['emp_lastname']) ?></td>
            <td><?= number_format((float) $emp['emp_rate'], 2) ?></td>
            <td><?= e($emp['emp_status']) ?></td>
            <td><?= e($emp['emp_department']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>
<?php page_footer();
