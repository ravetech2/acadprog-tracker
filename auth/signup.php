<?php require_once __DIR__ . '/../includes/functions.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $username = strtolower(trim($_POST['username'] ?? ''));
    $email = strtolower(trim($_POST['email'] ?? ''));
    $p = $_POST['password'] ?? '';
    if (strlen($name) < 2 || !preg_match('/^[a-z0-9_.-]{3,20}$/', $username) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($p) < 8 || $p !== ($_POST['confirm_password'] ?? ''))
        $err = 'Check your details. Username must be 3–20 characters and password at least 8 characters.';
    else {
        try {
            $s = $conn->prepare("INSERT INTO users(full_name,username,email,password_hash,role) VALUES(?,?,?,?, 'student')");
            $h = password_hash($p, PASSWORD_DEFAULT);
            $s->bind_param('ssss', $name, $username, $email, $h);
            $s->execute();
            flash('Student account created. Please sign in.');
            go('auth/login.php');
        } catch (mysqli_sql_exception $e) {
            $err = 'Username or email already exists.';
        }
    }
}
page_header('Student registration'); ?>
<div class="auth-card">
    <h1>Create student account</h1><?php if ($err)
        echo '<p class="error">' . e($err) . '</p>'; ?>
    <form method="post"><?php csrf_field(); ?><label>Full name<input name="full_name"
                required></label><label>Username<input name="username" required></label><label>Email<input type="email"
                name="email" required></label><label>Password<input type="password" name="password" minlength="8"
                required></label><label>Confirm password<input type="password" name="confirm_password"
                required></label><button class="btn">Create account</button></form>
    <p>Already registered? <a href="login.php">Sign in</a></p>
</div><?php page_footer(); ?>