<?php
session_start();
require_once __DIR__ . '/db.php';
$conn = get_connection();
$role = isset($_POST['role']) ? $_POST['role'] : '';
$id = isset($_POST['id']) ? $_POST['id'] : '';
$pwd = isset($_POST['password']) ? $_POST['password'] : '';
if ($role === 'student') {
  $stmt = mysqli_prepare($conn, 'select student_no, student_name from student where student_no=? and password=?');
  mysqli_stmt_bind_param($stmt, 'ss', $id, $pwd);
} elseif ($role === 'teacher') {
  $stmt = mysqli_prepare($conn, 'select teacher_no, teacher_name from teacher where teacher_no=? and password=?');
  mysqli_stmt_bind_param($stmt, 'ss', $id, $pwd);
} elseif ($role === 'admin') {
  $stmt = mysqli_prepare($conn, 'select admin_no, admin_name from admin where admin_no=? and password=?');
  mysqli_stmt_bind_param($stmt, 'ss', $id, $pwd);
} else {
  http_response_code(400);
  echo '角色错误';
  close_connection();
  exit;
}
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if ($res && mysqli_num_rows($res) === 1) {
  $row = mysqli_fetch_row($res);
  $_SESSION['role'] = $role;
  $_SESSION['id'] = $row[0];
  $_SESSION['name'] = $row[1];
  header('Location: ../index.php');
} else {
  echo '账号或密码错误';
}
close_connection();
?>

