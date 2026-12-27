<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
require_once __DIR__ . '/../config/db.php';
function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}
function base_url(): string
{
    $d = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    if (in_array(basename($d), ['admin', 'teacher', 'student', 'auth']))
        $d = rtrim(dirname($d), '/');
    return $d;
}
function url_for(string $p): string
{
    return base_url() . '/' . ltrim($p, '/');
}
function go(string $p): never
{
    header('Location: ' . url_for($p));
    exit;
}
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}
function require_login(): array
{
    if (!current_user())
        go('auth/login.php');
    return current_user();
}
function require_role(string $role): array
{
    $u = require_login();
    if ($u['role'] !== $role)
        redirect_role();
    return $u;
}
function redirect_role(): never
{
    $r = current_user()['role'] ?? '';
    go(in_array($r, ['admin', 'teacher', 'student']) ? $r . '/dashboard.php' : 'auth/login.php');
}
function flash(string $m): void
{
    $_SESSION['flash'] = $m;
}
function notice(): void
{
    if (isset($_SESSION['flash'])) {
        echo '<div class="notice">' . e($_SESSION['flash']) . '</div>';
        unset($_SESSION['flash']);
    }
}
function status_badge(string $status, ?string $deadline = null, ?string $submittedAt = null): string
{
    if ($submittedAt !== null && $deadline !== null && substr($submittedAt, 0, 10) > $deadline) {
        $label = 'Late';
        $class = 'late';
    } elseif (in_array($status, ['received', 'completed'], true)) {
        $label = 'Submitted';
        $class = 'submitted';
    } elseif ($status === 'revise') {
        $label = 'Needs revision';
        $class = 'late';
    } elseif ($deadline !== null && $deadline < date('Y-m-d')) {
        $label = 'Late';
        $class = 'late';
    } else {
        $label = 'Not submitted';
        $class = 'not-submitted';
    }
    return '<span class="status-badge status-' . e($class) . '"><span class="status-dot"></span>' . e($label) . '</span>';
}
function save_upload(string $field, string $folder): ?string
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE)
        return null;
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK)
        throw new RuntimeException('The file could not be uploaded. Check the upload size and folder permissions.');
    if ($file['size'] > 10 * 1024 * 1024)
        throw new RuntimeException('File is too large. Maximum allowed size is 10 MB.');
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowed, true))
        throw new RuntimeException('Unsupported file type. Use PDF, Office documents, TXT, ZIP, JPG, or PNG.');
    $dir = __DIR__ . '/../uploads/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir))
        throw new RuntimeException('Could not create the upload folder.');
    if (!is_writable($dir))
        throw new RuntimeException('Upload folder is not writable.');
    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name))
        throw new RuntimeException('Could not save the uploaded file. Check folder permissions.');
    return $name;
}
function file_link(string $type, int $id, string $label): string
{
    return '<a href="' . e(url_for('download.php?type=' . $type . '&id=' . $id)) . '">' . e($label) . '</a>';
}
function page_header(string $title): void
{
    $u = current_user();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($title) . ' | AcadProg Tracker</title><link rel="stylesheet" href="' . url_for('assets/css/style.css') . '"></head><body><header class="topbar"><a class="brand" href="' . url_for('index.php') . '">AcadProg <span>Tracker</span></a><nav>';
    if ($u) {
        $r = $u['role'];
        echo '<a href="' . url_for($r . '/dashboard.php') . '">Dashboard</a>';
        if ($r === 'teacher')
            echo '<a href="' . url_for('teacher/requirements.php') . '">Requirements</a><a href="' . url_for('teacher/monitor.php') . '">Monitor</a><a href="' . url_for('teacher/reports.php') . '">Reports</a>';
        if ($r === 'admin')
            echo '<a href="' . url_for('admin/users.php') . '">Accounts</a>';
        if ($r === 'student')
            echo '<a href="' . url_for('student/requirements.php') . '">Requirements</a><a href="' . url_for('student/tracker.php') . '">Tracker</a>';
        echo '<a href="' . url_for('auth/logout.php') . '">Logout</a>';
    } else
        echo '<a href="' . url_for('auth/login.php') . '">Sign in</a><a href="' . url_for('auth/signup.php') . '">Register</a>';
    echo '</nav></header><main class="container">';
}
function page_footer(): void
{
    echo '</main><footer>AcadProg Tracker</footer><script src="' . url_for('assets/js/app.js') . '"></script></body></html>';
}
function db_all(mysqli $c, string $sql, string $types = '', array $params = []): array
{
    $s = $c->prepare($sql);
    if ($types)
        $s->bind_param($types, ...$params);
    $s->execute();
    $r = $s->get_result()->fetch_all(MYSQLI_ASSOC);
    $s->close();
    return $r;
}
function db_one(mysqli $c, string $sql, string $types = '', array $params = []): ?array
{
    $a = db_all($c, $sql, $types, $params);
    return $a[0] ?? null;
}
function csrf_field(): void
{
    if (empty($_SESSION['csrf']))
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function check_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!isset($_POST['csrf'], $_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf']))) {
        http_response_code(419);
        exit('Invalid request token. Reload and try again.');
    }
}
check_csrf();
