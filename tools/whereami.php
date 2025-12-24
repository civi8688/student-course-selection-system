<?php
header('Content-Type: text/plain; charset=utf-8');
echo __FILE__ . "\n";
echo (isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : '') . "\n";
$base = dirname(__FILE__);
$targets = [
  'php/import_sql.php',
  'php/db.php',
  'php/permission.php',
  'php/process_login.php',
  'php/util.php',
  'sql/schema.sql',
  'sql/enrollment.sql',
  'index.php',
  'course_list.php',
  'login.php'
];
foreach ($targets as $t) {
  $p = $base . DIRECTORY_SEPARATOR . $t;
  echo $t . ' ' . (is_file($p) ? 'FOUND' : 'MISS') . ' ' . $p . "\n";
}
?>
