<?php require_once __DIR__ . '/../includes/functions.php';
$u = require_role('teacher');
$q = $conn->prepare('SELECT COUNT(*) n FROM requirements WHERE teacher_id=?');
$q->bind_param('i', $u['id']);
$q->execute();
$n = (int) $q->get_result()->fetch_assoc()['n'];
page_header('Teacher dashboard');
notice(); ?>
<div class="heading">
    <p class="eyebrow">TEACHER PORTAL</p>
    <h1>Welcome, <?= e($u['name']) ?></h1>
    <p>Manage requirements and monitor student progress.</p>
</div>
<div class="stats">
    <div class="stat"><b><?= $n ?></b><small>Your requirements</small></div>
</div>
<section class="panel"><a class="btn" href="requirements.php">Create requirements</a> <a class="btn outline"
        href="monitor.php">Monitor students</a> <a class="btn outline" href="reports.php">Student reports</a></section>
<?php page_footer(); ?>