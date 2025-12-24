<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/permission.php';
require_once __DIR__ . '/util.php';
if (!is_student()) {
  http_response_code(403);
  echo '仅学生可退选课程';
  exit;
}
$conn = get_connection();
ensure_enrollment_schema($conn);
$courseNo = isset($_GET['course_no']) ? intval($_GET['course_no']) : 0;
$studentNo = $_SESSION['id'];
if ($courseNo <= 0) {
  http_response_code(400);
  echo '参数错误';
  close_connection();
  exit;
}
$stmt = mysqli_prepare($conn, 'delete from enrollment where student_no=? and course_no=?');
mysqli_stmt_bind_param($stmt, 'si', $studentNo, $courseNo);
if (!mysqli_stmt_execute($stmt)) {
  header('Location: ../course_list.php?message=' . urlencode('退选失败'));
} else {
  header('Location: ../course_list.php?message=' . urlencode('退选成功'));
}
close_connection();
?>
