<?php require_once __DIR__ . '/../includes/functions.php';
$u = require_role('admin');
$users = (int) $conn->query('SELECT COUNT(*) n FROM users')->fetch_assoc()['n'];
$students = (int) $conn->query("SELECT COUNT(*) n FROM users WHERE role='student'")->fetch_assoc()['n'];
$teachers = (int) $conn->query("SELECT COUNT(*) n FROM users WHERE role='teacher'")->fetch_assoc()['n'];
page_header('Admin dashboard');
notice(); ?>
<div class="heading">
    <p class="eyebrow">ADMINISTRATION</p>
    <h1>Welcome, <?= e($u['name']) ?></h1>
    <p>Manage user accounts and access.</p>
</div>
<div class="stats">
    <div class="stat"><b><?= $users ?></b><small>Total accounts</small></div>
    <div class="stat"><b><?= $students ?></b><small>Student accounts</small></div>
    <div class="stat"><b><?= $teachers ?></b><small>Teacher accounts</small></div>
</div>
<section class="panel">
    <h2>Account management</h2><a class="btn" href="users.php">Manage accounts</a>
</section><?php page_footer(); ?>