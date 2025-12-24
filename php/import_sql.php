<?php
require_once __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');
$conn = get_connection();
$filesParam = isset($_GET['file']) ? $_GET['file'] : (__DIR__ . '/../sql/schema.sql');
$files = array_map('trim', explode(',', $filesParam));
foreach ($files as $file) {
  if (!is_file($file)) {
    echo "未找到SQL文件: $file\n";
    continue;
  }
  $sql = file_get_contents($file);
  $statements = array_filter(array_map('trim', preg_split('/;\s*[\r\n]+/', $sql)));
  mysqli_begin_transaction($conn);
  foreach ($statements as $s) {
    if ($s === '') { continue; }
    if (!mysqli_query($conn, $s)) {
      $errno = mysqli_errno($conn);
      $err = mysqli_error($conn);
      mysqli_rollback($conn);
      http_response_code(500);
      echo "执行失败:\nFILE: $file\nSQL: $s\nERRNO: $errno\nERROR: $err\n";
      mysqli_close($conn);
      exit;
    }
  }
  mysqli_commit($conn);
  echo "导入完成: $file\n";
}
mysqli_close($conn);
?>
