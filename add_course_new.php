<?php
require_once __DIR__ . '/permission.php';
if (!is_teacher()) {
    header("Location: login.php");
    exit;
}
$account_no = isset($_SESSION['id']) ? $_SESSION['id'] : '';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>添加课程 - 湖北恩施学院（课程管理系统）</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">湖北恩施学院（课程管理系统）</a></h1>
            <nav class="navbar"><a href="index.php">首页</a>
                <a href="course_list.php">返回所有课程列表</a>
                <a href="my_taught_courses.php">管理我教授的课程</a>
                <span style="color: white; margin-left: 10px;">您好："<?php echo htmlspecialchars(isset($_SESSION['name']) ? $_SESSION['name'] : ''); ?>"</span>
                <a href="php/logout.php">注销</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h3>添加新课程</h3>
            <form action="process_add_course_new.php" method="post">
                <label>课程名称</label>
                <input type="text" name="course_name" placeholder="请输入课程名称" required>
                
                <label>人数上限</label>
                <select name="up_limit">
                    <option value="60">60人上限</option>
                    <option value="150">150人上限</option>
                    <option value="230">230人上限</option>
                </select>
                
                <label>课程描述</label>
                <textarea name="description" rows="5" placeholder="请输入课程详细描述" required></textarea>
                
                <label>教师工号 (只读)</label>
                <input type="text" name="teacher_no" value="<?php echo htmlspecialchars($account_no, ENT_QUOTES, 'UTF-8'); ?>" readonly style="background-color: #e9ecef;">
                
                <div style="margin-top: 1rem;">
                    <button type="submit" class="btn-primary">添加课程</button>
                    <input type="reset" class="btn-secondary" value="重置">
                </div>
            </form>
        </div>
    </div>
</body>
</html>
