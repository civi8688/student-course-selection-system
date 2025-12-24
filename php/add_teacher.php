<?php
session_start();
echo '<h3>教师注册</h3>';
echo '<form method="post" action="php/process_add_teacher.php">';
echo '<label>工号：<input name="teacher_no" required></label><br/>';
echo '<label>密码：<input name="password" type="password" required></label><br/>';
echo '<label>姓名：<input name="teacher_name" required></label><br/>';
echo '<label>联系方式：<input name="teacher_contact" required></label><br/>';
echo '<button type="submit">注册</button>';
echo '</form>';
?>

