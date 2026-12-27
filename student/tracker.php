<?php require_once __DIR__ . '/../includes/functions.php';
$u = require_role('student');
$rows = db_all($conn, 'SELECT r.title,r.deadline,a.status,a.score,a.submitted_at,a.updated_at FROM assignments a JOIN requirements r ON r.id=a.requirement_id WHERE a.student_id=? ORDER BY r.deadline', 'i', [$u['id']]);
$total = count($rows);
$done = count(array_filter($rows, fn($r) => $r['status'] === 'completed'));
$pct = $total ? round($done / $total * 100) : 0;
page_header('AcadProg tracker'); ?>
<h1>AcadProg Tracker</h1>
<section class="panel">
    <h2>Overall progress: <?= $pct ?>%</h2>
    <div class="progress"><span style="width:<?= $pct ?>%"></span></div>
    <p><?= $done ?> of <?= $total ?> requirements completed.</p>
</section>
<section class="panel table-wrap">
    <table>
        <tr>
            <th>Requirement</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Score</th>
            <th>Last update</th>
        </tr><?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['title']) ?></td>
                <td><?= e($r['deadline']) ?></td>
                <td><?= status_badge($r['status'], $r['deadline'], $r['submitted_at']) ?></td>
                <td><?= $r['score'] !== null ? e(rtrim(rtrim(number_format((float) $r['score'], 2, '.', ''), '0'), '.')) . '/100' : '—' ?>
                </td>
                <td><?= e($r['updated_at'] ?? '—') ?></td>
            </tr><?php endforeach; ?>
    </table>
</section><?php page_footer(); ?>