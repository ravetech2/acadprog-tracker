<?php require_once __DIR__ . '/../includes/functions.php';
$u = require_role('teacher');
$rows = db_all($conn, 'SELECT r.title,r.deadline,COUNT(a.id) total,SUM(a.status="completed") completed,SUM(a.status="pending" AND r.deadline<CURDATE()) overdue FROM requirements r LEFT JOIN assignments a ON a.requirement_id=r.id WHERE r.teacher_id=? GROUP BY r.id ORDER BY r.deadline', 'i', [$u['id']]);
page_header('Student reports'); ?>
<h1>Student reports</h1>
<section class="panel table-wrap">
    <table>
        <tr>
            <th>Requirement</th>
            <th>Deadline</th>
            <th>Assigned</th>
            <th>Completed</th>
            <th>Overdue</th>
        </tr><?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['title']) ?></td>
                <td><?= e($r['deadline']) ?></td>
                <td><?= $r['total'] ?></td>
                <td><?= $r['completed'] ?? 0 ?></td>
                <td><?= $r['overdue'] ?? 0 ?></td>
            </tr><?php endforeach; ?>
    </table><button class="btn" onclick="window.print()">Print report</button>
</section><?php page_footer(); ?>