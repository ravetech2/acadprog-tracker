<?php require_once __DIR__ . '/../includes/functions.php';
if (current_user())
    redirect_role();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = strtolower(trim($_POST['username'] ?? ''));
    $row = db_one($conn, 'SELECT * FROM users WHERE username=?', 's', [$u]);
    if ($row && password_verify($_POST['password'] ?? '', $row['password_hash'])) {
        $_SESSION['user'] = ['id' => (int) $row['id'], 'name' => $row['full_name'], 'username' => $row['username'], 'role' => $row['role']];
        redirect_role();
    }
    $err = 'Username or password is incorrect.';
}
page_header('Sign in'); ?>
<div class="auth-card">
    <h1>Sign in</h1><?php if ($err)
        echo '<p class="error">' . e($err) . '</p>'; ?>
    <form method="post"><?php csrf_field(); ?><label>Username<input name="username"
                required></label><label>Password<input type="password" name="password" required></label><button
            class="btn">Sign in</button></form>
    <p>No account? <a href="signup.php">Register as a student</a></p>
</div><?php page_footer(); ?>