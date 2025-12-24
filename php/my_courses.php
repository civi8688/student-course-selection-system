<?php
session_start();
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/php/permission.php';
require_once __DIR__ . '/php/util.php';
if (!is_student()) {
  echo '请以学生身份登录';
  exit;
}
$conn = get_connection();
ensure_enrollment_schema($conn);
$studentNo = $_SESSION['id'];
$stmt = mysqli_prepare($conn, 'select c.course_no, c.course_name, t.teacher_name, t.teacher_contact from enrollment e join course c on e.course_no=c.course_no join teacher t on c.teacher_no=t.teacher_no where e.student_no=?');
mysqli_stmt_bind_param($stmt, 's', $studentNo);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
echo '<h3>我已选课程</h3>';
if ($res && mysqli_num_rows($res) > 0) {
  echo '<table border="1" cellpadding="6">';
  echo '<tr><th>课程编号</th><th>课程名称</th><th>教师</th><th>联系方式</th><th>操作</th></tr>';
  while ($row = mysqli_fetch_assoc($res)) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($row['course_no'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($row['course_name'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($row['teacher_name'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($row['teacher_contact'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td><a href="php/unenroll_course.php?course_no=' . intval($row['course_no']) . '">退选该课程</a></td>';
    echo '</tr>';
  }
  echo '</table>';
} else {
  echo '您暂时没有选课！';
}
close_connection();
?>
