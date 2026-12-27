<?php
require_once __DIR__ . '/includes/functions.php';
$u = require_login();
$type = $_GET['type'] ?? '';
$id = (int) ($_GET['id'] ?? 0);
$file = null;
$folder = '';
if ($type === 'requirement') {
    $row = db_one($conn, 'SELECT r.attachment_file,r.teacher_id FROM requirements r WHERE r.id=?', 'i', [$id]);
    if ($row && ($u['role'] === 'admin' || $u['id'] === (int) $row['teacher_id'] || db_one($conn, 'SELECT id FROM assignments WHERE requirement_id=? AND student_id=?', 'ii', [$id, $u['id']]))) {
        $file = $row['attachment_file'];
        $folder = 'requirements';
    }
} elseif ($type === 'submission') {
    $row = db_one($conn, 'SELECT a.submission_file,a.student_id,r.teacher_id FROM assignments a JOIN requirements r ON r.id=a.requirement_id WHERE a.id=?', 'i', [$id]);
    if ($row && ($u['role'] === 'admin' || $u['id'] === (int) $row['student_id'] || ($u['role'] === 'teacher' && $u['id'] === (int) $row['teacher_id']))) {
        $file = $row['submission_file'];
        $folder = 'submissions';
    }
}
if (!$file) {
    http_response_code(404);
    exit('File not found or access denied.');
}
$path = __DIR__ . '/uploads/' . $folder . '/' . basename($file);
if (!is_file($path)) {
    http_response_code(404);
    exit('The uploaded file is missing.');
}
$downloadName = $type === 'submission' ? 'student-submission' : 'activity-file';
$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$downloadName .= '.' . $ext;
header('X-Content-Type-Options: nosniff');
header('Content-Type: application/octet-stream');
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
readfile($path);
exit;
