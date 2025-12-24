<?php
session_start();
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/php/permission.php';

if (!is_login() || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$conn = get_connection();
$sql = "select * from student";
$res = mysqli_query($conn, $sql);
$name = isset($_SESSION['name']) ? $_SESSION['name'] : '';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>学生账号管理 - 湖北恩施学院</title>
    <link rel="stylesheet" href="css/style.css">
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
        <div class="card">
            <h3>学生账号列表</h3>
            <div style="margin-bottom: 1rem;"><a href="index.php" class="btn btn-secondary">返回首页</a></div>
            
            <?php if (isset($_GET['message']) && $_GET['message'] !== ''): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['message']); ?>
                </div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>学号</th>
                        <th>姓名</th>
                        <th>联系方式</th>
                        <th>班级编号</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($res && mysqli_num_rows($res) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['student_no']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['contact']); ?></td>
                                <td><?php echo htmlspecialchars($row['class_no']); ?></td>
                                <td><a href="edit_student.php?id=<?php echo urlencode($row['student_no']); ?>" class="btn-primary" style="padding: 4px 8px; font-size: 14px;">修改</a></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5">暂无学生账号</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php close_connection(); ?>
