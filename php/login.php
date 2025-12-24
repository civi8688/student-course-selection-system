<?php
session_start();
echo '<h3>登录</h3>';
echo '<form method="post" action="php/process_login.php">';
echo '<label><input type="radio" name="role" value="student" checked> 学生</label>';
echo '<label><input type="radio" name="role" value="teacher"> 教师</label>';
echo '<label><input type="radio" name="role" value="admin"> 管理员</label><br/>';
echo '<label>账号：<input name="id" required></label><br/>';
echo '<label>密码：<input name="password" type="password" required></label><br/>';
echo '<button type="submit">登录</button>';
echo '</form>';
?>

