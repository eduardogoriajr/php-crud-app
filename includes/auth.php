<?php
declare(strict_types=1);

function is_logged_in(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['username']);
}

/** Put at the top of any page that needs a logged-in user. */
function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function login_user(array $row): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']      = (int) $row['cs_id'];
    $_SESSION['username']     = $row['cs_username'];
    $_SESSION['account_type'] = $row['account_type'];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
