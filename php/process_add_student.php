<?php
require_once __DIR__ . '/db.php';
$conn = get_connection();
$no = isset($_POST['student_no']) ? $_POST['student_no'] : '';
$pwd = isset($_POST['password']) ? $_POST['password'] : '';
$name = isset($_POST['student_name']) ? $_POST['student_name'] : '';
$contact = isset($_POST['contact']) ? $_POST['contact'] : '';
$classNo = isset($_POST['class_no']) ? $_POST['class_no'] : '';
$existsStmt = mysqli_prepare($conn, 'select 1 from classes where class_no=?');
mysqli_stmt_bind_param($existsStmt, 's', $classNo);
mysqli_stmt_execute($existsStmt);
$existsRes = mysqli_stmt_get_result($existsStmt);
if (!$existsRes || mysqli_num_rows($existsRes) === 0) {
  $insClass = mysqli_prepare($conn, 'insert into classes(class_no, class_name, department_name) values (?,?,?)');
  $clsName = '默认班级' . $classNo;
  $dept = '默认院系';
  mysqli_stmt_bind_param($insClass, 'iss', $classNo, $clsName, $dept);
  @mysqli_stmt_execute($insClass);
}
$stmt = mysqli_prepare($conn, 'insert into student(student_no,password,student_name,contact,class_no) values (?,?,?,?,?)');
mysqli_stmt_bind_param($stmt, 'sssss', $no, $pwd, $name, $contact, $classNo);
if (mysqli_stmt_execute($stmt)) {
  echo '注册成功';
  echo '<br/><a href="../login.php">去登录</a>';
} else {
  http_response_code(500);
  echo '注册失败';
}
close_connection();
?>
