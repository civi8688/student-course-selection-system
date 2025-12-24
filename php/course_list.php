<?php
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/php/permission.php';
require_once __DIR__ . '/php/util.php';
$conn = get_connection();
ensure_enrollment_schema($conn);
$selected = [];
if (is_student()) {
  $stmtSel = mysqli_prepare($conn, 'select course_no from enrollment where student_no=?');
  mysqli_stmt_bind_param($stmtSel, 's', $_SESSION['id']);
  mysqli_stmt_execute($stmtSel);
  $resSel = mysqli_stmt_get_result($stmtSel);
  if ($resSel) {
    while ($rowSel = mysqli_fetch_assoc($resSel)) {
      $selected[intval($rowSel['course_no'])] = true;
    }
  }
}
$audit = isset($_GET['audit']) && $_GET['audit'] === '1';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$base = 'select c.course_no, c.course_name, c.description, c.status, c.up_limit, t.teacher_name, t.teacher_contact, (c.up_limit - ifnull(e.enrolled,0)) as available from course c join teacher t on c.teacher_no=t.teacher_no left join (select course_no, count(*) as enrolled from enrollment group by course_no) e on e.course_no=c.course_no';
$conds = [];
if ($audit) { $conds[] = "c.status='已审核'"; }
if ($q !== '') {
  $qEsc = mysqli_real_escape_string($conn, $q);
  $like = "'%" . $qEsc . "%'";
  $conds[] = "(c.course_name like $like or c.description like $like or t.teacher_name like $like)";
}
$sql = $base . (count($conds) ? (' where ' . implode(' and ', $conds)) : '');
$res = mysqli_query($conn, $sql);
echo '<div><a href="course_list.php?audit=1">浏览通过审核的课程</a> <a href="my_courses.php">查看自己选修的课程</a> <a href="php/logout.php">注销</a></div>';
echo '<h3>课程列表</h3>';
if (isset($_GET['message']) && $_GET['message'] !== '') {
  echo '<div style="color:red">' . htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8') . '</div>';
}
echo '<form method="get" action="course_list.php">';
echo '<input name="q" value="' . htmlspecialchars($q, ENT_QUOTES, 'UTF-8') . '" placeholder="请输入关键字">';
echo '<input type="hidden" name="audit" value="' . ($audit ? '1' : '0') . '">';
echo '<button type="submit">全文检索</button>';
echo '</form>';
if ($res) {
  echo '<table border="1" cellpadding="6">';
  echo '<tr><th>课程编号</th><th>课程名称</th><th>描述</th><th>状态</th><th>人数上限</th><th>教师</th><th>联系方式</th><th>可选人数</th><th>操作</th></tr>';
  while ($row = mysqli_fetch_assoc($res)) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($row['course_no'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($row['course_name'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($row['up_limit'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($row['teacher_name'], ENT_QUOTES, 'UTF-8') . '</td>';
    echo '<td>' . htmlspecialchars($row['teacher_contact'], ENT_QUOTES, 'UTF-8') . '</td>';
    $available = isset($row['available']) ? intval($row['available']) : intval($row['up_limit']);
    echo '<td>' . htmlspecialchars($available, ENT_QUOTES, 'UTF-8') . '</td>';
    $cno = intval($row['course_no']);
    if (is_student() && isset($selected[$cno])) {
      echo '<td><a href="php/unenroll_course.php?course_no=' . $cno . '">退选该课程</a></td>';
    } elseif (is_student() && $row['status'] === '已审核' && $available > 0) {
      echo '<td><a href="php/choose_course.php?course_no=' . $cno . '">选修该课程</a></td>';
    } else {
      echo '<td>暂时无法操作</td>';
    }
    echo '</tr>';
  }
  echo '</table>';
} else {
  echo '暂无课程';
}
close_connection();
?>
