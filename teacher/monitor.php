<?php
require_once __DIR__ . '/../includes/functions.php';
$u = require_role('teacher');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aid = (int) ($_POST['assignment_id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    $note = trim($_POST['note'] ?? '');
    $rawScore = trim($_POST['score'] ?? '');
    try {
        if (!in_array($status, ['pending', 'received', 'revise', 'completed'], true))
            throw new RuntimeException('Invalid status.');
        $score = null;
        if ($rawScore !== '') {
            if (!is_numeric($rawScore))
                throw new RuntimeException('Score must be a number.');
            $score = (float) $rawScore;
            if ($score < 0 || $score > 100)
                throw new RuntimeException('Score must be between 0 and 100.');
        }
        if ($score === null) {
            $s = $conn->prepare('UPDATE assignments a JOIN requirements r ON r.id=a.requirement_id SET a.status=?,a.teacher_note=?,a.score=NULL WHERE a.id=? AND r.teacher_id=?');
            $s->bind_param('ssii', $status, $note, $aid, $u['id']);
        } else {
            $s = $conn->prepare('UPDATE assignments a JOIN requirements r ON r.id=a.requirement_id SET a.status=?,a.teacher_note=?,a.score=? WHERE a.id=? AND r.teacher_id=?');
            $s->bind_param('ssdii', $status, $note, $score, $aid, $u['id']);
        }
        $s->execute();
        flash('Submission status and score saved.');
        $s->close();
    } catch (Throwable $e) {
        flash('Could not save grade: ' . $e->getMessage());
    }
    go('teacher/monitor.php');
}

$rows = db_all($conn, 'SELECT a.id,a.status,a.teacher_note,a.score,a.submission_file,a.submitted_at,u.full_name,r.title,r.deadline FROM assignments a JOIN requirements r ON r.id=a.requirement_id JOIN users u ON u.id=a.student_id WHERE r.teacher_id=? ORDER BY r.deadline,u.full_name', 'i', [$u['id']]);
page_header('Monitor students');
notice(); ?>
<h1>Monitor student submissions</h1>
<section class="panel table-wrap">
    <table>
        <tr>
            <th>Requirement</th>
            <th>Student</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Submitted file</th>
            <th>Score</th>
            <th>Update grade / feedback</th>
        </tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['title']) ?></td>
                <td><?= e($r['full_name']) ?></td>
                <td><?= e($r['deadline']) ?></td>
                <td><?= status_badge($r['status'], $r['deadline'], $r['submitted_at']) ?></td>
                <td><?php if ($r['submission_file']): ?><?= file_link('submission', (int) $r['id'], 'Download student file') ?><br><small><?= e($r['submitted_at']) ?></small><?php else: ?>Not
                        submitted<?php endif; ?></td>
                <td><?= $r['score'] !== null ? e(rtrim(rtrim(number_format((float) $r['score'], 2, '.', ''), '0'), '.')) . '/100' : 'Not graded' ?>
                </td>
                <td>
                    <form method="post"><?php csrf_field(); ?>
                        <input type="hidden" name="assignment_id" value="<?= $r['id'] ?>">
                        <label>Status<select
                                name="status"><?php foreach (['pending' => 'Not submitted', 'received' => 'Submitted', 'revise' => 'Needs revision', 'completed' => 'Completed'] as $k => $v): ?>
                                    <option value="<?= $k ?>" <?= $r['status'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                                <?php endforeach; ?>
                            </select></label>
                        <label>Score (0–100)<input type="number" name="score" min="0" max="100" step="0.01"
                                value="<?= e($r['score'] ?? '') ?>" placeholder="e.g. 95"></label>
                        <label>Teacher feedback<input name="note" value="<?= e($r['teacher_note']) ?>"
                                placeholder="Feedback (optional)"></label>
                        <button class="btn small">Save</button>
                    </form>
                </td>
            </tr><?php endforeach; ?>
    </table>
</section><?php page_footer(); ?>