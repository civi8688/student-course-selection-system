<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/permission.php';

if (!is_login() || $_SESSION['role'] !== 'admin') {
    die('无权操作');
}

$student_no = isset($_POST['student_no']) ? $_POST['student_no'] : '';
$student_name = isset($_POST['student_name']) ? $_POST['student_name'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$contact = isset($_POST['contact']) ? $_POST['contact'] : '';
$class_no = isset($_POST['class_no']) ? intval($_POST['class_no']) : 0;

if (empty($student_no)) {
    die('参数错误');
}

$conn = get_connection();

// Check if class exists, if not create a default one
$existsStmt = mysqli_prepare($conn, 'select 1 from classes where class_no=?');
mysqli_stmt_bind_param($existsStmt, 'i', $class_no);
mysqli_stmt_execute($existsStmt);
$existsRes = mysqli_stmt_get_result($existsStmt);
if (!$existsRes || mysqli_num_rows($existsRes) === 0) {
  $insClass = mysqli_prepare($conn, 'insert into classes(class_no, class_name, department_name) values (?,?,?)');
  $clsName = '默认班级' . $class_no;
  $dept = '默认院系';
  mysqli_stmt_bind_param($insClass, 'iss', $class_no, $clsName, $dept);
  @mysqli_stmt_execute($insClass);
}

// Update student
$sql = 'update student set student_name=?, contact=?, class_no=?';
$types = 'ssi';
$params = [$student_name, $contact, $class_no];

if (!empty($password)) {
    $sql .= ', password=?';
    $types .= 's';
    $params[] = $password;
}

$sql .= ' where student_no=?';
$types .= 's';
$params[] = $student_no;

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../student_list.php?message=' . urlencode('修改成功'));
} else {
    die('修改失败: ' . mysqli_error($conn));
}
close_connection();
?>
