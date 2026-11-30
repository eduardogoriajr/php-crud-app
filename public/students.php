<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$search = isset($_GET['search']) && is_string($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $like = '%' . addcslashes($search, '%_\\') . '%';
    $stmt = db()->prepare(
        "SELECT * FROM stud_profile
         WHERE stud_firstname LIKE ? ESCAPE '\\' OR stud_lastname LIKE ? ESCAPE '\\'
         ORDER BY id"
    );
    $stmt->execute([$like, $like]);
} else {
    $stmt = db()->query('SELECT * FROM stud_profile ORDER BY id');
}
$students = $stmt->fetchAll();

page_header('Students');
?>
<div class="card">
    <h1>Students</h1>
    <form method="get" class="inline">
        <input type="text" name="search" placeholder="Search name..." value="<?= e($search) ?>">
        <button type="submit">Search</button>
        <a class="btn" href="student_form.php">+ Add student</a>
    </form>

    <?php if (!$students): ?>
        <p>No students found.</p>
    <?php else: ?>
    <table>
        <tr><th>ID</th><th>First name</th><th>Last name</th><th>City</th><th>Actions</th></tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= e($s['id']) ?></td>
            <td><?= e($s['stud_firstname']) ?></td>
            <td><?= e($s['stud_lastname']) ?></td>
            <td><?= e($s['stud_city']) ?></td>
            <td class="actions">
                <a href="student_form.php?id=<?= (int) $s['id'] ?>">Update</a>
                <a href="student_buy.php?id=<?= (int) $s['id'] ?>">Buy</a>
                <form method="post" action="student_delete.php" onsubmit="return confirm('Delete this student?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                    <button type="submit" class="link-button danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>
<?php page_footer();
