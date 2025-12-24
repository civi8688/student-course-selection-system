<?php
session_start();
require_once __DIR__ . '/php/db.php';
$conn = get_connection();
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
$name = isset($_SESSION['name']) ? $_SESSION['name'] : '';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>湖北恩施学院（课程管理系统）</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">湖北恩施学院（课程管理系统）</a></h1>
            <nav class="navbar">
                <?php if ($role): ?>
                    <span style="color: white; margin-left: 10px;">您好："<?php echo htmlspecialchars($name); ?>"</span>
                    <a href="php/logout.php">注销</a>
                <?php else: ?>
                    <a href="login.php">登录</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <?php if (isset($_GET['message']) && $_GET['message'] !== ''): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <?php if ($role): ?>
            <div class="card">
                <h3>功能菜单</h3>
                <ul class="dashboard-links">
                    <li><a href="course_list.php">所有课程列表</a></li>
                    
                    <?php if ($role === 'student'): ?>
                        <li><a href="my_courses.php">我的已选课程</a></li>
                    <?php endif; ?>
                    
                    <?php if ($role === 'teacher'): ?>
                        <li><a href="my_taught_courses.php">管理我教授的课程</a></li>
                        <li><a href="add_course_new.php">添加新课程</a></li>
                    <?php endif; ?>
                    
                    <?php if ($role === 'admin'): ?>
                        <li><a href="student_list.php">浏览学生账号</a></li>
                        <li><a href="teacher_list.php">浏览教师账号</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 4rem 2rem;">
                <h2>欢迎使用湖北恩施学院课程管理系统</h2>
                <p>请登录以进行选课或管理课程。</p>
                <div style="margin-top: 2rem;">
                    <a href="login.php" class="btn btn-primary">立即登录</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php close_connection(); ?>

