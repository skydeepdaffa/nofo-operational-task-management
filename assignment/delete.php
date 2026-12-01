<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$taskid = trim($_POST['taskid'] ?? '');
$employeeid = trim($_POST['employeeid'] ?? '');
if ($taskid === '' || $employeeid === '') {
    header('Location: index.php?error=' . urlencode('Parameter penugasan tidak lengkap.'));
    exit;
}

try {
    $stmt = $conn->prepare('DELETE FROM public.mengerjakan WHERE taskid = :taskid AND employeeid = :employeeid');
    $stmt->execute([':taskid' => $taskid, ':employeeid' => $employeeid]);
    header('Location: index.php?success=delete');
    exit;
} catch (PDOException $e) {
    error_log('Assignment delete error: ' . $e->getMessage());
    header('Location: index.php?error=' . urlencode('Gagal membatalkan penugasan.'));
    exit;
}
