<?php
if (!file_exists(__DIR__ . '/php/db.php')) {
  echo '缺少文件: php/db.php';
  exit;
}
require_once __DIR__ . '/php/db.php';
if (file_exists(__DIR__ . '/php/permission.php')) {
  require_once __DIR__ . '/php/permission.php';
} else {
  function is_login(){return false;}
  function is_student(){return false;}
  function is_teacher(){return false;}
  function is_admin(){return false;}
}
if (file_exists(__DIR__ . '/php/util.php')) {
  require_once __DIR__ . '/php/util.php';
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = get_connection();
ensure_enrollment_schema($conn);
$selected = [];
if (is_student()) {
  $stmtSel = mysqli_prepare($conn, 'select course_no from enrollment where student_no=?');
  mysqli_stmt_bind_param($stmtSel, 's', $_SESSION['id']);
  mysqli_stmt_execute($stmtSel);
  $resSel = mysqli_stmt_get_result($stmtSel);
  if ($resSel) {
    while ($rowSel = mysqli_fetch_assoc($resSel)) {
      $selected[intval($rowSel['course_no'])] = true;
    }
  }
}
$audit = isset($_GET['audit']) && $_GET['audit'] === '1';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$base = 'select c.course_no, c.course_name, c.description, c.status, c.up_limit, c.teacher_no, t.teacher_name, t.teacher_contact, (c.up_limit - ifnull(e.enrolled,0)) as available from course c join teacher t on c.teacher_no=t.teacher_no left join (select course_no, count(*) as enrolled from enrollment group by course_no) e on e.course_no=c.course_no';
$conds = [];
if ($audit) { $conds[] = "c.status='已审核'"; }
if ($q !== '') {
  $qEsc = mysqli_real_escape_string($conn, $q);
  $like = "'%" . $qEsc . "%'";
  $conds[] = "(c.course_name like $like or c.description like $like or t.teacher_name like $like)";
}
$sql = $base . (count($conds) ? (' where ' . implode(' and ', $conds)) : '');
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>课程列表 - 湖北恩施学院（课程管理系统）</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">湖北恩施学院（课程管理系统）</a></h1>
            <nav class="navbar"><a href="index.php">首页</a>
                <a href="course_list.php?audit=1">浏览通过审核的课程</a>
                <?php if (is_student()): ?>
                    <a href="my_courses.php">查看自己选修的课程</a>
                <?php elseif (is_teacher()): ?>
                    <a href="my_taught_courses.php">管理我教授的课程</a>
                    <a href="add_course_new.php">添加课程</a>
                <?php endif; ?>
                <span style="color: white; margin-left: 10px;">您好："<?php echo htmlspecialchars(isset($_SESSION['name']) ? $_SESSION['name'] : ''); ?>"</span>
                <a href="php/logout.php">注销</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h3>课程列表</h3>
            
            <?php if (isset($_GET['message']) && $_GET['message'] !== ''): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="get" action="course_list.php" style="margin-bottom: 2rem; max-width: 100%;">
                <div style="display: flex; gap: 10px;">
                    <input name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="请输入课程名称、描述或教师姓名关键字" style="flex: 1; margin-bottom: 0;">
                    <input type="hidden" name="audit" value="<?php echo ($audit ? '1' : '0'); ?>">
                    <button type="submit" class="btn-primary" style="margin-bottom: 0;">全文检索</button>
                </div>
            </form>

            <?php if ($res): ?>
                <table>
                    <thead>
                        <tr>
                            <th>课程编号</th>
                            <th>课程名称</th>
                            <th>描述</th>
                            <th>状态</th>
                            <th>人数上限</th>
                            <th>教师</th>
                            <th>联系方式</th>
                            <th>可选人数</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['course_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['course_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['up_limit'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['teacher_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['teacher_contact'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <?php $available = isset($row['available']) ? intval($row['available']) : intval($row['up_limit']); ?>
                                <td><?php echo htmlspecialchars($available, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php 
                                    $cno = intval($row['course_no']);
                                    if (is_student()) {
                                        if (isset($selected[$cno])) {
                                            echo '<a class="op-unselect" href="php/unenroll_course.php?course_no=' . $cno . '">退选该课程</a>';
                                        } elseif ($row['status'] === '已审核' && $available > 0) {
                                            echo '<a class="op-select" href="php/choose_course.php?course_no=' . $cno . '">选修该课程</a>';
                                        } else {
                                            echo '<span style="color: #999;">无法选修</span>';
                                        }
                                    } elseif (is_teacher()) {
                                        if (isset($_SESSION['id']) && $row['teacher_no'] === $_SESSION['id']) {
                                            echo '<a class="op-delete" href="delete_course.php?course_no=' . $cno . '" onclick="return confirm(\'确定要删除此课程吗？\');">删除</a>';
                                        } else {
                                            echo '<span style="color: #999;">无权操作</span>';
                                        }
                                    } elseif (is_admin()) { if ($row['status'] !== '已审核') { echo '<a class="op-select" href="php/process_course_status.php?action=approve&course_no=' . $cno . '">通过</a> '; } if ($row['status'] !== '审核不通过') { echo '<a class="op-unselect" href="php/process_course_status.php?action=reject&course_no=' . $cno . '">不通过</a> '; }
                                        echo '<a class="op-delete" href="delete_course.php?course_no=' . $cno . '" onclick="return confirm(\'管理员确定要删除此课程吗？\');">删除</a>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>暂无课程信息。</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php close_connection(); ?>

