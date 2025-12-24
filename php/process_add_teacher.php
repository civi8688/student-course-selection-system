<?php
require_once __DIR__ . '/db.php';
$conn = get_connection();
$no = isset($_POST['teacher_no']) ? $_POST['teacher_no'] : '';
$pwd = isset($_POST['password']) ? $_POST['password'] : '';
$name = isset($_POST['teacher_name']) ? $_POST['teacher_name'] : '';
$contact = isset($_POST['teacher_contact']) ? $_POST['teacher_contact'] : '';
$stmt = mysqli_prepare($conn, 'insert into teacher(teacher_no,password,teacher_name,teacher_contact) values (?,?,?,?)');
mysqli_stmt_bind_param($stmt, 'ssss', $no, $pwd, $name, $contact);
if (mysqli_stmt_execute($stmt)) {
  echo '注册成功';
  echo '<br/><a href="../login.php">去登录</a>';
} else {
  http_response_code(500);
  echo '注册失败';
}
close_connection();
?>

