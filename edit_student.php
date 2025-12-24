<?php
session_start();
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/php/permission.php';

if (!is_login() || $_SESSION['role'] !== 'admin') {
    die('无权操作');
}

$id = isset($_GET['id']) ? $_GET['id'] : '';
if (empty($id)) {
    die('参数错误');
}

$conn = get_connection();
$stmt = mysqli_prepare($conn, 'select * from student where student_no=?');
mysqli_stmt_bind_param($stmt, 's', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($res);
$name = isset($_SESSION['name']) ? $_SESSION['name'] : '';

if (!$student) {
    die('学生不存在');
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>修改学生信息 - 湖北恩施学院</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">湖北恩施学院（课程管理系统）</a></h1>
            <nav class="navbar"><a href="index.php">首页</a>
                <span style="color: white; margin-left: 10px;">您好："<?php echo htmlspecialchars($name); ?>"</span>
                <a href="php/logout.php">注销</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h3>修改学生信息</h3>
            <form action="php/process_edit_student.php" method="post">
                <div class="form-group">
                    <label>学号 (不可修改)</label>
                    <input type="text" name="student_no" value="<?php echo htmlspecialchars($student['student_no']); ?>" readonly style="background-color: #eee;">
                </div>
                <div class="form-group">
                    <label>姓名</label>
                    <input type="text" name="student_name" value="<?php echo htmlspecialchars($student['student_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>密码 (留空则不修改)</label>
                    <input type="text" name="password" placeholder="请输入新密码">
                </div>
                <div class="form-group">
                    <label>联系方式</label>
                    <input type="text" name="contact" value="<?php echo htmlspecialchars($student['contact']); ?>" required>
                </div>
                <div class="form-group">
                    <label>班级编号</label>
                    <input type="number" name="class_no" value="<?php echo htmlspecialchars($student['class_no']); ?>" required>
                </div>
                <div style="margin-top: 20px;">
                    <button type="submit" class="btn-primary">保存修改</button>
                    <a href="student_list.php" class="btn-secondary" style="margin-left: 10px;">返回列表</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php close_connection(); ?>
