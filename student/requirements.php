<?php
require_once __DIR__ . '/../includes/functions.php';
$u = require_role('student');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aid = (int) ($_POST['assignment_id'] ?? 0);
    try {
        $assignment = db_one($conn, 'SELECT a.id,a.status,r.deadline FROM assignments a JOIN requirements r ON r.id=a.requirement_id WHERE a.id=? AND a.student_id=?', 'ii', [$aid, $u['id']]);
        if (!$assignment)
            throw new RuntimeException('Assignment not found.');
        if ($assignment['status'] === 'completed')
            throw new RuntimeException('This requirement is already marked completed.');
        $file = save_upload('submission', 'submissions');
        if (!$file)
            throw new RuntimeException('Choose a file before submitting.');
        $s = $conn->prepare("UPDATE assignments SET submission_file=?,submitted_at=NOW(),status='received' WHERE id=? AND student_id=?");
        $s->bind_param('sii', $file, $aid, $u['id']);
        $s->execute();
        flash('Your file has been submitted successfully.');
    } catch (Throwable $e) {
        flash('Submission failed: ' . $e->getMessage());
    }
    go('student/requirements.php');
}
$rows = db_all($conn, 'SELECT a.id assignment_id,a.status,a.teacher_note,a.score,a.submission_file,a.submitted_at,r.id requirement_id,r.title,r.instructions,r.deadline,r.attachment_file,t.full_name teacher FROM assignments a JOIN requirements r ON r.id=a.requirement_id JOIN users t ON t.id=r.teacher_id WHERE a.student_id=? ORDER BY r.deadline', 'i', [$u['id']]);
page_header('Assigned requirements');
notice(); ?>
<h1>Assigned requirements</h1>
<?php foreach ($rows as $r): ?>
    <section class="panel">
        <div class="item">
            <h2><?= e($r['title']) ?></h2><?= status_badge($r['status'], $r['deadline'], $r['submitted_at']) ?>
        </div>
        <p><b>Teacher:</b> <?= e($r['teacher']) ?> · <b>Deadline:</b> <?= e($r['deadline']) ?></p>
        <p><?= nl2br(e($r['instructions'])) ?></p><?php if ($r['attachment_file']): ?>
            <p><b>Activity file:</b> <?= file_link('requirement', (int) $r['requirement_id'], 'Download teacher file') ?></p>
        <?php endif; ?>
        <?php if ($r['score'] !== null): ?>
            <p><b>Score:</b> <?= e(rtrim(rtrim(number_format((float) $r['score'], 2, '.', ''), '0'), '.')) ?> / 100</p><?php else: ?>
            <p><b>Score:</b> Not graded yet</p><?php endif; ?>\n<?php if ($r['teacher_note']): ?>
            <p><b>Teacher feedback:</b> <?= e($r['teacher_note']) ?></p><?php endif; ?>
        <?php if ($r['submission_file']): ?>
            <p><b>Your submitted file:</b>
                <?= file_link('submission', (int) $r['assignment_id'], 'Download your submission') ?>        <?php if ($r['submitted_at']): ?>
                    · Submitted <?= e($r['submitted_at']) ?><?php endif; ?></p><?php endif; ?>
        <?php if ($r['status'] !== 'completed'): ?>
            <form method="post" enctype="multipart/form-data" class="submission-form"><?php csrf_field(); ?><input type="hidden"
                    name="assignment_id"
                    value="<?= $r['assignment_id'] ?>"><label><?= $r['submission_file'] ? 'Replace submitted file' : 'Submit your activity file' ?><input
                        type="file" name="submission" required
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.jpg,.jpeg,.png"></label><small>Maximum file
                    size: 10 MB. Accepted: PDF, Word, Excel, PowerPoint, TXT, ZIP, JPG, PNG.</small>
                <p><button class="btn">Submit file</button></p>
            </form><?php endif; ?>
    </section><?php endforeach; ?>
<?php if (!$rows)
    echo '<section class="panel">No requirements assigned yet.</section>';
page_footer(); ?>