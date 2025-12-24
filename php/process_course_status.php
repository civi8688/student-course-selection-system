<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/permission.php';

if (!is_login() || $_SESSION['role'] !== 'admin') {
    die('无权操作');
}

$course_no = isset($_GET['course_no']) ? intval($_GET['course_no']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($course_no <= 0 || !in_array($action, ['approve', 'reject'])) {
    die('参数错误');
}

$status = ($action === 'approve') ? '已审核' : '审核不通过';

$conn = get_connection();
$stmt = mysqli_prepare($conn, 'update course set status=? where course_no=?');
mysqli_stmt_bind_param($stmt, 'si', $status, $course_no);

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../course_list.php?message=' . urlencode('操作成功'));
} else {
    header('Location: ../course_list.php?message=' . urlencode('操作失败: ' . mysqli_error($conn)));
}
close_connection();
?>
