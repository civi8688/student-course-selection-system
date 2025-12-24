<?php
session_start();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - 湖北恩施学院（课程管理系统）</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">湖北恩施学院（课程管理系统）</a></h1>
        </div>
    </header>

    <div class="container">
        <div class="card login-container">
            <h3>用户登录</h3>
            <form method="post" action="php/process_login.php">
                <div class="radio-group">
                    <label><input type="radio" name="role" value="student" checked> 学生</label>
                    <label><input type="radio" name="role" value="teacher"> 教师</label>
                    <label><input type="radio" name="role" value="admin"> 管理员</label>
                </div>
                
                <input name="id" type="text" placeholder="请输入账号/工号/学号" required>
                <input name="password" type="password" placeholder="请输入密码" required>
                
                <button type="submit" class="btn-primary" style="width: 100%;">登录</button>
            </form>
            <div style="margin-top: 1rem; font-size: 0.9rem;">
                <a href="add_student.php">学生注册</a> | <a href="add_teacher.php">教师注册</a>
            </div>
        </div>
    </div>
</body>
</html>
