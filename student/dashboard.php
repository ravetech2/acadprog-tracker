<?php require_once __DIR__ . '/../includes/functions.php';
$u = require_role('student');
$c = db_one($conn, "SELECT COUNT(*) total,SUM(status='completed') completed,SUM(status='pending') pending FROM assignments WHERE student_id=?", 'i', [$u['id']]);
page_header('Student dashboard'); ?>
<div class="heading">
    <p class="eyebrow">STUDENT PORTAL</p>
    <h1>Welcome, <?= e($u['name']) ?></h1>
    <p>Track your assigned school requirements.</p>
</div>
<div class="stats">
    <div class="stat"><b><?= $c['total'] ?? 0 ?></b><small>Assigned</small></div>
    <div class="stat"><b><?= $c['completed'] ?? 0 ?></b><small>Completed</small></div>
    <div class="stat"><b><?= $c['pending'] ?? 0 ?></b><small>Pending</small></div>
</div>
<section class="panel"><a class="btn" href="requirements.php">View requirements</a> <a class="btn outline"
        href="tracker.php">View progress tracker</a></section><?php page_footer(); ?>