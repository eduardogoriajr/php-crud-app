<?php
require __DIR__ . '/../includes/bootstrap.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
if (is_post()) {
    csrf_check();
    $username = post_str('username');
    $password = $_POST['password'] ?? '';
    $status   = post_str('status');
    $type     = post_str('user_type');

    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
        $errors[] = 'Username must be 3-50 characters: letters, numbers, dot, dash or underscore.';
    }
    if (!is_string($password) || strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if (!in_array($status, ['active', 'inactive'], true)) {
        $errors[] = 'Invalid status.';
    }
    if (!in_array($type, ['customer', 'student', 'employee'], true)) {
        $errors[] = 'Invalid account type.';
    }

    if (!$errors) {
        $check = db()->prepare('SELECT 1 FROM cs_account WHERE cs_username = ?');
        $check->execute([$username]);
        if ($check->fetch()) {
            $errors[] = 'That username is already taken.';
        }
    }

    if (!$errors) {
        $ins = db()->prepare(
            'INSERT INTO cs_account (cs_username, cs_password, cs_status, account_type, cs_account_created)
             VALUES (?, ?, ?, ?, ?)'
        );
        $ins->execute([$username, password_hash($password, PASSWORD_DEFAULT), $status, $type, date('Y-m-d H:i:s')]);
        flash('success', 'Registered successfully. You can log in now.');
        redirect('login.php');
    }
}

page_header('Register', false);
?>
<form class="form" method="post">
    <h1 class="login-title">Registration</h1>
    <?php foreach ($errors as $err): ?><div class="flash error"><?= e($err) ?></div><?php endforeach; ?>
    <?= csrf_field() ?>
    <input type="text" class="login-input" name="username" placeholder="Username" value="<?= e($_POST['username'] ?? '') ?>" required>
    <input type="password" class="login-input" name="password" placeholder="Password (min. 8 characters)" required>
    <select class="login-user" name="status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>
    <select class="login-user" name="user_type">
        <option value="customer">Customer</option>
        <option value="student">Student</option>
        <option value="employee">Employee</option>
    </select>
    <input type="submit" value="Register" class="login-button">
    <p class="link"><a href="login.php">Already have an account? Login</a></p>
</form>
<?php page_footer();
