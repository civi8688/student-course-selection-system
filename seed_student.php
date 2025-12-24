<?php
require_once __DIR__ . '/db.php';
$no = isset($_GET['no']) ? $_GET['no'] : '20240001';
$pwd = isset($_GET['pwd']) ? $_GET['pwd'] : '123456';
$name = isset($_GET['name']) ? $_GET['name'] : '张三';
$contact = isset($_GET['contact']) ? $_GET['contact'] : '18888888888';
$classNo = isset($_GET['class']) ? intval($_GET['class']) : 1;
$conn = get_connection();
$stmt = mysqli_prepare($conn, 'insert into student(student_no,password,student_name,contact,class_no) values (?,?,?,?,?)');
mysqli_stmt_bind_param($stmt, 'ssssi', $no, $pwd, $name, $contact, $classNo);
if (!mysqli_stmt_execute($stmt)) {
  http_response_code(500);
  echo '插入失败: ' . mysqli_error($conn);
} else {
  echo '插入成功';
}
close_connection();
?>
