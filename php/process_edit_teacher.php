<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/permission.php';

if (!is_login() || $_SESSION['role'] !== 'admin') {
    die('无权操作');
}

$teacher_no = isset($_POST['teacher_no']) ? $_POST['teacher_no'] : '';
$teacher_name = isset($_POST['teacher_name']) ? $_POST['teacher_name'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$teacher_contact = isset($_POST['teacher_contact']) ? $_POST['teacher_contact'] : '';

if (empty($teacher_no)) {
    die('参数错误');
}

$conn = get_connection();

// Update teacher
$sql = 'update teacher set teacher_name=?, teacher_contact=?';
$types = 'ss';
$params = [$teacher_name, $teacher_contact];

if (!empty($password)) {
    $sql .= ', password=?';
    $types .= 's';
    $params[] = $password;
}

$sql .= ' where teacher_no=?';
$types .= 's';
$params[] = $teacher_no;

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../teacher_list.php?message=' . urlencode('修改成功'));
} else {
    die('修改失败: ' . mysqli_error($conn));
}
close_connection();
?>
