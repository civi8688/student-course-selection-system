<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/permission.php';
require_once __DIR__ . '/util.php';
if (!is_student()) {
  http_response_code(403);
  echo '仅学生可选修课程';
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
$stmt = mysqli_prepare($conn, 'select status, up_limit, (up_limit - ifnull(e.enrolled,0)) as available from course c left join (select course_no, count(*) as enrolled from enrollment group by course_no) e on e.course_no=c.course_no where c.course_no=?');
mysqli_stmt_bind_param($stmt, 'i', $courseNo);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if (!$res || mysqli_num_rows($res) !== 1) {
  echo '课程不存在';
  close_connection();
  exit;
}
$row = mysqli_fetch_assoc($res);
if ($row['status'] !== '已审核') {
  header('Location: ../index.php?message=' . urlencode('课程未审核，无法选修'));
  close_connection();
  exit;
}
if (intval($row['available']) <= 0) {
  header('Location: ../index.php?message=' . urlencode('余量不足，选修失败'));
  close_connection();
  exit;
}
$stmt2 = mysqli_prepare($conn, 'select 1 from enrollment where student_no=? and course_no=?');
mysqli_stmt_bind_param($stmt2, 'si', $studentNo, $courseNo);
mysqli_stmt_execute($stmt2);
$res2 = mysqli_stmt_get_result($stmt2);
if ($res2 && mysqli_num_rows($res2) > 0) {
  header('Location: ../index.php?message=' . urlencode('您已选修该课程'));
  close_connection();
  exit;
}
$stmt3 = mysqli_prepare($conn, 'insert into enrollment(student_no, course_no) values (?, ?)');
mysqli_stmt_bind_param($stmt3, 'si', $studentNo, $courseNo);
if (!mysqli_stmt_execute($stmt3)) {
  header('Location: ../course_list.php?message=' . urlencode('选修失败'));
} else {
  header('Location: ../course_list.php?message=' . urlencode('选修成功'));
}
close_connection();
?>
