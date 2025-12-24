<?php
require_once __DIR__ . '/php/db.php';
// Ensure session is started for permission check if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/permission.php';

if (!is_teacher()) {
    die("未授权访问");
}

$conn = get_connection();
$course_name = isset($_POST['course_name']) ? $_POST['course_name'] : '';
$up_limit = isset($_POST['up_limit']) ? intval($_POST['up_limit']) : 60;
$description = isset($_POST['description']) ? $_POST['description'] : '';
$teacher_no = isset($_SESSION['id']) ? $_SESSION['id'] : '';

// Validate inputs
if (empty($course_name) || empty($teacher_no)) {
    die("课程名和教师工号不能为空");
}

$status = '未审核';

// Using prepared statement to prevent SQL injection
$stmt = mysqli_prepare($conn, 'insert into course(course_name, up_limit, description, status, teacher_no) values (?,?,?,?,?)');
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 'sisss', $course_name, $up_limit, $description, $status, $teacher_no);

if (mysqli_stmt_execute($stmt)) {
    $message = '课程添加成功';
} else {
    $message = '课程添加失败: ' . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
close_connection();

header('Location:index.php?message=' . urlencode($message));
?>
