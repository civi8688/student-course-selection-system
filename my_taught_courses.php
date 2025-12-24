<?php
session_start();
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/permission.php';

if (!is_teacher()) {
    header("Location: login.php");
    exit;
}

$conn = get_connection();
$teacher_no = $_SESSION['id'];
$teacher_name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Teacher';

// Query for courses taught by this teacher
$stmt = mysqli_prepare($conn, 'select course_no, course_name, description, status, up_limit from course where teacher_no = ?');
mysqli_stmt_bind_param($stmt, 's', $teacher_no);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>我教授的课程 - 湖北恩施学院（课程管理系统）</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">湖北恩施学院（课程管理系统）</a></h1>
            <nav class="navbar"><a href="index.php">首页</a>
                <a href="course_list.php">返回所有课程列表</a>
                <a href="add_course_new.php">添加新课程</a>
                <span style="color: white; margin-left: 10px;">您好："<?php echo htmlspecialchars(isset($_SESSION['name']) ? $_SESSION['name'] : ''); ?>"</span>
                <a href="php/logout.php">注销</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h3>我教授的课程 (<?php echo htmlspecialchars($teacher_name); ?>)</h3>
            
            <?php if (isset($_GET['message']) && $_GET['message'] !== ''): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <?php if ($res && mysqli_num_rows($res) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>课程编号</th>
                            <th>课程名称</th>
                            <th>描述</th>
                            <th>状态</th>
                            <th>人数上限</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['course_no']); ?></td>
                                <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td><?php echo htmlspecialchars($row['status']); ?></td>
                                <td><?php echo htmlspecialchars($row['up_limit']); ?></td>
                                <td>
                                    <a class="op-delete" href="delete_course.php?course_no=<?php echo $row['course_no']; ?>" onclick="return confirm('确定要删除此课程吗？');">删除课程</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>您尚未添加任何课程。</p>
                <p><a href="add_course_new.php" class="btn btn-primary">立即添加课程</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php close_connection(); ?>
