<?php require_once __DIR__ . '/includes/functions.php';
$name = 'Administrator';
$username = 'admin';
$email = 'admin@school.local';
$password = 'admin12345';
$exists = db_one($conn, 'SELECT id FROM users WHERE username=?', 's', [$username]);
if (!$exists) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $s = $conn->prepare("INSERT INTO users(full_name,username,email,password_hash,role) VALUES(?,?,?,?,'admin')");
    $s->bind_param('ssss', $name, $username, $email, $hash);
    $s->execute();
    echo 'Admin created. Username: admin | Password: admin12345';
} else
    echo 'Admin account already exists.';
