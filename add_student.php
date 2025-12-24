<?php
session_start();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>学生注册 - 湖北恩施学院（课程管理系统）</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">湖北恩施学院（课程管理系统）</a></h1>
            <nav class="navbar">
                <a href="login.php">返回登录</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h3>学生注册</h3>
            <form method="post" action="php/process_add_student.php">
                <label>学号</label>
                <input name="student_no" type="text" placeholder="请输入学号" required>
                
                <label>密码</label>
                <input name="password" type="password" placeholder="设置登录密码" required>
                
                <label>姓名</label>
                <input name="student_name" type="text" placeholder="请输入真实姓名" required>
                
                <label>联系方式</label>
                <input name="contact" type="text" placeholder="请输入手机号或邮箱" required>
                
                <label>班级号</label>
                <input name="class_no" type="text" placeholder="请输入班级号" required>
                
                <div style="margin-top: 1rem;">
                    <button type="submit" class="btn-primary">立即注册</button>
                    <a href="login.php" class="btn btn-secondary" style="margin-left: 10px;">取消</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
