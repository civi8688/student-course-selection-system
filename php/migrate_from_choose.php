<?php
if (file_exists(__DIR__ . '/config.local.php')) {
  require __DIR__ . '/config.local.php';
}
$host = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
$user = defined('DB_USER') ? DB_USER : 'root';
$pass = defined('DB_PASS') ? DB_PASS : '';
$port = defined('DB_PORT') ? intval(DB_PORT) : 3306;
$charset = defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4';
$conn = @mysqli_connect($host, $user, $pass, null, $port);
if (!$conn) { die('连接失败: ' . mysqli_connect_error()); }
mysqli_set_charset($conn, $charset);
$hasChoose = false; $hasBuchi = false;
$r1 = mysqli_query($conn, "show databases like 'choose'");
if ($r1 && mysqli_num_rows($r1) > 0) { $hasChoose = true; }
$r2 = mysqli_query($conn, "show databases like 'buchinirou'");
if ($r2 && mysqli_num_rows($r2) > 0) { $hasBuchi = true; }
if (!$hasChoose) { echo '源数据库 choose 不存在'; exit; }
if (!$hasBuchi) {
  $collation = ($charset === 'utf8mb4') ? 'utf8mb4_unicode_ci' : ($charset . '_general_ci');
  mysqli_query($conn, "create database if not exists buchinirou default character set " . $charset . " collate " . $collation);
  $hasBuchi = true;
}
$tables = ['teacher','classes','course','student','admin','enrollment'];
foreach ($tables as $t) {
  mysqli_query($conn, "create table if not exists buchinirou.`$t` like choose.`$t`");
  $cntRes = mysqli_query($conn, "select count(*) as c from buchinirou.`$t`");
  $hasRows = false; if ($cntRes) { $row = mysqli_fetch_assoc($cntRes); $hasRows = intval($row['c']) > 0; }
  if (!$hasRows) {
    mysqli_query($conn, "insert ignore into buchinirou.`$t` select * from choose.`$t`");
  }
}
mysqli_query($conn, "drop view if exists buchinirou.course_teacher_view");
mysqli_query($conn, "create view buchinirou.course_teacher_view as select c.course_no,c.course_name,c.description,c.status,c.up_limit,t.teacher_name,t.teacher_contact,c.up_limit as available from buchinirou.course c join buchinirou.teacher t on c.teacher_no=t.teacher_no");
echo "迁移完成\n";
foreach ($tables as $t) {
  $rc = mysqli_query($conn, "select count(*) as c from buchinirou.`$t`");
  if ($rc) { $rw = mysqli_fetch_assoc($rc); echo $t . ': ' . $rw['c'] . "\n"; }
}
mysqli_close($conn);
?>
