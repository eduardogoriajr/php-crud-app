<?php
require __DIR__ . '/../includes/bootstrap.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';
if (is_post()) {
    csrf_check();
    $username = post_str('username');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT * FROM cs_account WHERE cs_username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !is_string($password) || !password_verify($password, $user['cs_password'])) {
        $error = 'Incorrect username or password.';
    } elseif ($user['cs_status'] !== 'active') {
        $error = 'This account is inactive.';
    } else {
        login_user($user);
        redirect('dashboard.php');
    }
}

page_header('Login', false);
?>
<form class="form" method="post">
    <h1 class="login-title">Login</h1>
    <?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <input type="text" class="login-input" name="username" placeholder="Username" value="<?= e($_POST['username'] ?? '') ?>" required autofocus>
    <input type="password" class="login-input" name="password" placeholder="Password" required>
    <input type="submit" value="Login" class="login-button">
    <p class="link"><a href="register.php">New account</a></p>
</form>
<?php page_footer();
