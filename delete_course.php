<?php
session_start();
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/permission.php';

// Check permissions
if (!is_login()) {
    header("Location: login.php");
    exit;
}

$course_no = isset($_GET['course_no']) ? intval($_GET['course_no']) : 0;
if ($course_no <= 0) {
    header("Location: index.php?message=" . urlencode("无效的课程编号"));
    exit;
}

$conn = get_connection();
$current_user_id = $_SESSION['id'];

if (is_admin()) {
    $sql = "delete from course where course_no = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $course_no);
} elseif (is_teacher()) {
    // Teacher can only delete their own courses.
    $sql = "delete from course where course_no = ? and teacher_no = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'is', $course_no, $current_user_id);
} else {
    header("Location: index.php?message=" . urlencode("您无权删除该课程！"));
    exit;
}

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $message = "课程删除成功！";
    } else {
        $message = "删除失败：未找到课程或无权删除。";
    }
} else {
    // Catch FK constraint violation
    if (mysqli_errno($conn) == 1451) {
        $message = "无法删除：该课程已有学生选修。";
    } else {
        $message = "删除失败：" . mysqli_error($conn);
    }
}

close_connection();
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
if (strpos($referer, 'delete_course.php') !== false) {
    $referer = 'index.php';
}

header("Location: " . $referer . (strpos($referer, '?') !== false ? '&' : '?') . "message=" . urlencode($message));
?>
