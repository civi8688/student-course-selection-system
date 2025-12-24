<?php
session_start();
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/php/permission.php';
require_once __DIR__ . '/php/util.php';
if (!is_student()) {
  header("Location: login.php");
  exit;
}
$conn = get_connection();
ensure_enrollment_schema($conn);
$studentNo = $_SESSION['id'];
$stmt = mysqli_prepare($conn, 'select c.course_no, c.course_name, t.teacher_name, t.teacher_contact from enrollment e join course c on e.course_no=c.course_no join teacher t on c.teacher_no=t.teacher_no where e.student_no=?');
mysqli_stmt_bind_param($stmt, 's', $studentNo);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>我的已选课程 - 湖北恩施学院（课程管理系统）</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">湖北恩施学院（课程管理系统）</a></h1>
            <nav class="navbar"><a href="index.php">首页</a>
                <a href="course_list.php">返回所有课程列表</a>
                <span style="color: white; margin-left: 10px;">您好："<?php echo htmlspecialchars(isset($_SESSION['name']) ? $_SESSION['name'] : ''); ?>"</span>
                <a href="php/logout.php">注销</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h3>我已选课程</h3>

            <?php if ($res && mysqli_num_rows($res) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>课程编号</th>
                            <th>课程名称</th>
                            <th>教师</th>
                            <th>联系方式</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['course_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['course_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['teacher_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['teacher_contact'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><a class="op-unselect" href="php/unenroll_course.php?course_no=<?php echo intval($row['course_no']); ?>">退选该课程</a></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>您暂时没有选课！</p>
                <p><a href="course_list.php" class="btn btn-primary">去选课</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php close_connection(); ?>
