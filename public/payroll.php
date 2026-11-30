<?php
// Payroll calculator (evolved from the original Feb13.php exercise). Nothing is stored.
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$in = ['fname' => '', 'lname' => '', 'rate' => '', 'hours' => '', 'department' => PAYROLL_DEPARTMENTS[0]];
$errors = [];
$result = null;

if (is_post()) {
    csrf_check();
    foreach (array_keys($in) as $k) {
        $in[$k] = post_str($k);
    }
    if ($in['fname'] === '' || $in['lname'] === '') {
        $errors[] = 'First and last name are required.';
    }
    if (!is_numeric($in['rate']) || (float) $in['rate'] < 0) {
        $errors[] = 'Rate must be a number of 0 or more.';
    }
    if (!is_numeric($in['hours']) || (float) $in['hours'] < 0) {
        $errors[] = 'Hours of work must be a number of 0 or more.';
    }
    if (!in_array($in['department'], PAYROLL_DEPARTMENTS, true)) {
        $errors[] = 'Invalid department.';
    }
    if (!$errors) {
        $result = compute_payroll((float) $in['rate'], (float) $in['hours'], $in['department']);
    }
}

page_header('Payroll');
?>
<div class="card narrow">
    <h1>Payroll calculator</h1>
    <?php foreach ($errors as $err): ?><div class="flash error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post" class="stack">
        <?= csrf_field() ?>
        <label>First name <input type="text" name="fname" value="<?= e($in['fname']) ?>" required></label>
        <label>Last name <input type="text" name="lname" value="<?= e($in['lname']) ?>" required></label>
        <label>Rate <input type="number" name="rate" min="0" step="0.01" value="<?= e($in['rate']) ?>" required></label>
        <label>Hours of work <input type="number" name="hours" min="0" step="0.01" value="<?= e($in['hours']) ?>" required></label>
        <label>Department
            <select name="department">
                <?php foreach (PAYROLL_DEPARTMENTS as $d): ?>
                    <option <?= $d === $in['department'] ? 'selected' : '' ?>><?= e($d) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div><button type="submit">Calculate</button></div>
    </form>

    <?php if ($result): ?>
    <h2>Employee information</h2>
    <table>
        <tr><th>Full name</th><td><?= e($in['fname'] . ' ' . $in['lname']) ?></td></tr>
        <tr><th>Department</th><td><?= e($in['department']) ?></td></tr>
        <tr><th>Rate</th><td><?= number_format((float) $in['rate'], 2) ?></td></tr>
        <tr><th>Hours of work</th><td><?= e($in['hours']) ?></td></tr>
        <tr><th>Gross income</th><td><?= number_format($result['gross'], 2) ?></td></tr>
        <tr><th>Tax rate</th><td><?= rtrim(rtrim(number_format($result['tax_rate'] * 100, 2), '0'), '.') ?>%</td></tr>
        <tr><th>Withholding tax</th><td><?= number_format($result['tax'], 2) ?></td></tr>
        <tr><th>Net income</th><td><strong><?= number_format($result['net'], 2) ?></strong></td></tr>
    </table>
    <?php endif; ?>
</div>
<?php page_footer();
