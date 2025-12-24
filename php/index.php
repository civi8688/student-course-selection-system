<?php
session_start();
require_once __DIR__ . '/php/db.php';
$conn = get_connection();
$logged = isset($_SESSION['role']) ? $_SESSION['role'] : null;
echo '<h2>学生选课系统</h2>';
if ($logged) {
  $welcome = isset($_SESSION['name']) ? $_SESSION['name'] : '';
  echo '欢迎您，' . htmlspecialchars($logged, ENT_QUOTES, 'UTF-8') . '：' . htmlspecialchars($welcome, ENT_QUOTES, 'UTF-8') . '!';
} else {
  echo '当前未登录';
}
echo '<hr/>';
if (isset($_GET['message']) && $_GET['message'] !== '') {
  echo '<div style="color:red">' . htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8') . '</div>';
}
echo '<ul>';
echo '<li><a href="' . 'login.php' . '">登录</a></li>';
echo '<li><a href="' . 'add_student.php' . '">学生注册</a></li>';
echo '<li><a href="' . 'add_teacher.php' . '">教师注册</a></li>';
echo '<li><a href="' . 'course_list.php' . '">课程列表</a></li>';
if ($logged === 'student') {
  echo '<li><a href="' . 'my_courses.php' . '">查看已选课程</a></li>';
  echo '<li><a href="' . 'php/logout.php' . '">注销</a></li>';
}
echo '</ul>';
close_connection();
?>
