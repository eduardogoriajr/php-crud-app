<?php
declare(strict_types=1);

/** Escape text for safe HTML output. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/* ---------- flash messages ---------- */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Call at the top of every POST handler. */
function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Invalid or expired form. Go back, refresh the page and try again.');
    }
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/** Trimmed string from $_POST ('' if missing). */
function post_str(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

/* ---------- layout ---------- */
function page_header(string $title, bool $showNav = true): void
{
    echo "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n";
    echo "<meta charset=\"utf-8\">\n";
    echo "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n";
    echo '<title>' . e($title) . "</title>\n";
    echo "<link rel=\"stylesheet\" href=\"style.css\">\n</head>\n<body>\n";

    if ($showNav && is_logged_in()) {
        echo '<nav class="nav"><a href="dashboard.php">Dashboard</a>'
           . '<a href="students.php">Students</a>'
           . '<a href="employees.php">Employees</a>'
           . '<a href="payroll.php">Payroll</a>'
           . '<a href="gallery.php">Gallery</a>'
           . '<span class="spacer"></span>'
           . '<span class="who">' . e($_SESSION['username']) . '</span>'
           . '<a href="logout.php">Logout</a></nav>' . "\n";
    }

    echo '<main class="container">' . "\n";
    foreach (take_flashes() as $f) {
        echo '<div class="flash ' . e($f['type']) . '">' . e($f['message']) . "</div>\n";
    }
}

function page_footer(): void
{
    echo "</main>\n</body>\n</html>\n";
}

/* ---------- app constants ---------- */
const STORE_ITEMS          = ['CSS' => 50.00, 'Programming' => 60.00]; // student "Buy" catalog
const EMPLOYEE_STATUSES    = ['Fulltime', 'Part-time'];
const EMPLOYEE_DEPARTMENTS = ['Finance', 'Tech', 'Data', 'Transport Ops'];
