<?php
require_once __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');
$conn = get_connection();
echo "== Connection Info ==\n";
echo 'Host: ' . (isset($_GET['db_host']) ? $_GET['db_host'] : (defined('DB_HOST') ? DB_HOST : '')) . "\n";
echo 'User: ' . (isset($_GET['db_user']) ? $_GET['db_user'] : (defined('DB_USER') ? DB_USER : '')) . "\n";
echo 'Database: ' . (isset($_GET['db_name']) ? $_GET['db_name'] : (defined('DB_NAME') ? DB_NAME : '')) . "\n";
echo 'Charset: ' . (isset($_GET['db_charset']) ? $_GET['db_charset'] : (defined('DB_CHARSET') ? DB_CHARSET : '')) . "\n\n";
$res = mysqli_query($conn, 'select database() as db, @@version as version');
if ($res) {
  $row = mysqli_fetch_assoc($res);
  echo 'Current DB: ' . $row['db'] . "\n";
  echo 'MySQL Version: ' . $row['version'] . "\n\n";
}
$tables = mysqli_query($conn, 'show tables');
echo "== Tables ==\n";
if ($tables) {
  while ($t = mysqli_fetch_row($tables)) {
    echo $t[0] . "\n";
  }
}
echo "\n== Row Counts ==\n";
function count_table($conn, $name) {
  $r = mysqli_query($conn, 'select count(*) as c from ' . $name);
  if ($r) { $row = mysqli_fetch_assoc($r); echo $name . ': ' . $row['c'] . "\n"; }
}
foreach (['teacher','classes','course','student','admin','enrollment'] as $tn) {
  @count_table($conn, $tn);
}
close_connection();
?>

