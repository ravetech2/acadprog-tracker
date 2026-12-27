<?php
require_once __DIR__ . '/../includes/functions.php';
$u = require_role('teacher');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $instr = trim($_POST['instructions'] ?? '');
    $deadline = $_POST['deadline'] ?? '';
    $ids = $_POST['students'] ?? [];
    try {
        if ($title === '' || $deadline === '')
            throw new RuntimeException('Title and deadline are required.');
        $attachment = save_upload('attachment', 'requirements');
        $s = $conn->prepare('INSERT INTO requirements(teacher_id,title,instructions,deadline,attachment_file) VALUES(?,?,?,?,?)');
        $teacherId = (int) $u['id'];
        $s->bind_param('issss', $teacherId, $title, $instr, $deadline, $attachment);
        $s->execute();
        $rid = $conn->insert_id;
        if (!$ids) {
            $a = $conn->prepare("INSERT INTO assignments(requirement_id,student_id) SELECT ?,id FROM users WHERE role='student'");
            $a->bind_param('i', $rid);
            $a->execute();
        } else {
            $a = $conn->prepare("INSERT INTO assignments(requirement_id,student_id) SELECT ?,id FROM users WHERE id=? AND role='student'");
            foreach ($ids as $sid) {
                $sid = (int) $sid;
                $a->bind_param('ii', $rid, $sid);
                $a->execute();
            }
        }
        flash('Requirement posted and assigned successfully.');
    } catch (Throwable $e) {
        flash('Could not post requirement: ' . $e->getMessage());
    }
    go('teacher/requirements.php');
}
$students = db_all($conn, "SELECT id,full_name FROM users WHERE role='student' ORDER BY full_name");
$rows = db_all($conn, 'SELECT r.*,COUNT(a.id) assigned FROM requirements r LEFT JOIN assignments a ON a.requirement_id=r.id WHERE r.teacher_id=? GROUP BY r.id ORDER BY r.deadline', 'i', [$u['id']]);
page_header('Teacher requirements');
notice(); ?>
<h1>Requirements</h1>
<section class="panel">
    <h2>Post a requirement / activity</h2>
    <form method="post" enctype="multipart/form-data"><?php csrf_field(); ?><label>Title<input name="title"
                required></label><label>Instructions<textarea name="instructions"
                rows="3"></textarea></label><label>Deadline<input type="date" name="deadline" min="<?= date('Y-m-d') ?>"
                required></label><label>Attach activity file (optional, max 10 MB)<input type="file" name="attachment"
                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.jpg,.jpeg,.png"></label><label>Assign to
            students (select none to assign to all)</label><select name="students[]" multiple
            size="5"><?php foreach ($students as $st): ?>
                <option value="<?= $st['id'] ?>"><?= e($st['full_name']) ?></option><?php endforeach; ?>
        </select><button class="btn">Post requirement</button></form>
</section>
<section class="panel">
    <h2>Your posted requirements</h2>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Requirement</th>
                <th>Deadline</th>
                <th>Attachment</th>
                <th>Students</th>
            </tr><?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['title']) ?></td>
                    <td><?= e($r['deadline']) ?></td>
                    <td><?php if ($r['attachment_file']): ?><?= file_link('requirement', (int) $r['id'], 'Download file') ?><?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?= $r['assigned'] ?></td>
                </tr><?php endforeach; ?>
        </table>
    </div>
</section><?php page_footer(); ?>