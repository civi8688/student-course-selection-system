<?php
function get_connection() {
  if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
  }
  $host = isset($_GET['db_host']) ? $_GET['db_host'] : (defined('DB_HOST') ? DB_HOST : '127.0.0.1');
  $user = isset($_GET['db_user']) ? $_GET['db_user'] : (defined('DB_USER') ? DB_USER : 'root');
  $pass = isset($_GET['db_pass']) ? $_GET['db_pass'] : (defined('DB_PASS') ? DB_PASS : '');
  $db = isset($_GET['db_name']) ? $_GET['db_name'] : (defined('DB_NAME') ? DB_NAME : 'choose');
  $port = isset($_GET['db_port']) ? intval($_GET['db_port']) : (defined('DB_PORT') ? intval(DB_PORT) : 3306);
  $dbParam = ($db === '' || $db === null) ? null : $db;
  $conn = mysqli_connect($host, $user, $pass, $dbParam, $port);
  if (!$conn) {
    die('连接失败: ' . mysqli_connect_error());
  }
  $charset = isset($_GET['db_charset']) ? $_GET['db_charset'] : (defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4');
  mysqli_set_charset($conn, $charset);
  $GLOBALS['database_connection'] = $conn;
  return $conn;
}

function close_connection() {
  if (isset($GLOBALS['database_connection']) && $GLOBALS['database_connection']) {
    mysqli_close($GLOBALS['database_connection']);
    $GLOBALS['database_connection'] = null;
  }
}
?>
