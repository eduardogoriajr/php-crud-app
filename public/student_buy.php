<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT * FROM stud_profile WHERE id = ?');
$stmt->execute([$id ?: 0]);
$student = $stmt->fetch();
if (!$student) {
    flash('error', 'Student not found.');
    redirect('students.php');
}

if (is_post()) {
    csrf_check();
    $item = post_str('book');
    if (!array_key_exists($item, STORE_ITEMS)) {
        flash('error', 'Please choose an item.');
    } else {
        db()->prepare(
            'INSERT INTO stud_transaction (trans_date, stud_id, trans_item, trans_amount) VALUES (?, ?, ?, ?)'
        )->execute([date('Y-m-d H:i:s'), $student['id'], $item, STORE_ITEMS[$item]]);
        flash('success', "Purchase recorded: $item.");
    }
    redirect('student_buy.php?id=' . (int) $student['id']);
}

$history = db()->prepare('SELECT * FROM stud_transaction WHERE stud_id = ? ORDER BY trans_date DESC, trans_id DESC');
$history->execute([$student['id']]);
$history = $history->fetchAll();

page_header('Buy');
?>
<div class="card narrow">
    <h1>Purchase for <?= e($student['stud_firstname'] . ' ' . $student['stud_lastname']) ?></h1>
    <form method="post" class="stack">
        <?= csrf_field() ?>
        <label>Item
            <select name="book">
                <?php foreach (STORE_ITEMS as $name => $price): ?>
                    <option value="<?= e($name) ?>"><?= e($name) ?> &mdash; <?= number_format($price, 2) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div><button type="submit">Buy</button> <a class="btn secondary" href="students.php">Back</a></div>
    </form>

    <?php if ($history): ?>
        <h2>Purchase history</h2>
        <table>
            <tr><th>Date</th><th>Item</th><th>Amount</th></tr>
            <?php foreach ($history as $h): ?>
                <tr><td><?= e($h['trans_date']) ?></td><td><?= e($h['trans_item']) ?></td><td><?= number_format((float) $h['trans_amount'], 2) ?></td></tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
<?php page_footer();
