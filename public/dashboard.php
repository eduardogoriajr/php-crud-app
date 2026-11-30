<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$pdo = db();
$counts = [
    'Students'  => (int) $pdo->query('SELECT COUNT(*) FROM stud_profile')->fetchColumn(),
    'Employees' => (int) $pdo->query('SELECT COUNT(*) FROM emp_profile')->fetchColumn(),
    'Images'    => (int) $pdo->query('SELECT COUNT(*) FROM uploaded_image')->fetchColumn(),
];

page_header('Dashboard');
?>
<div class="card">
    <h1>Hello, <?= e($_SESSION['username']) ?>!</h1>
    <p>User #<?= e($_SESSION['user_id']) ?> &middot; <?= e(ucfirst($_SESSION['account_type'])) ?> account</p>
</div>
<div class="stats">
    <?php foreach ($counts as $label => $n): ?>
        <div class="card stat"><div class="num"><?= $n ?></div><div><?= e($label) ?></div></div>
    <?php endforeach; ?>
</div>
<?php page_footer();
