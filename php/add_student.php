<?php
session_start();
echo '<h3>学生注册</h3>';
echo '<form method="post" action="php/process_add_student.php">';
echo '<label>学号：<input name="student_no" required></label><br/>';
echo '<label>密码：<input name="password" type="password" required></label><br/>';
echo '<label>姓名：<input name="student_name" required></label><br/>';
echo '<label>联系方式：<input name="contact" required></label><br/>';
echo '<label>班级号：<input name="class_no" required></label><br/>';
echo '<button type="submit">注册</button>';
echo '</form>';
?>

