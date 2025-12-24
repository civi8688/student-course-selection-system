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
  $charset = isset($_GET['db_charset']) ? $_GET['db_charset'] : (defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4');
  $dbParam = ($db === '' || $db === null) ? null : $db;
  $conn = @mysqli_connect($host, $user, $pass, $dbParam, $port);
  if (!$conn && mysqli_connect_errno() == 1049 && $dbParam) {
    $bootstrap = @mysqli_connect($host, $user, $pass, null, $port);
    if (!$bootstrap) {
      die('杩炴帴澶辫触: ' . mysqli_connect_error());
    }
    $collation = ($charset === 'utf8mb4') ? 'utf8mb4_unicode_ci' : ($charset . '_general_ci');
    mysqli_query($bootstrap, "create database if not exists `" . $db . "` default character set " . $charset . " collate " . $collation);
    mysqli_close($bootstrap);
    $conn = mysqli_connect($host, $user, $pass, $dbParam, $port);
  }
  if (!$conn) {
    die('杩炴帴澶辫触: ' . mysqli_connect_error());
  }
  mysqli_set_charset($conn, $charset);
  if (file_exists(__DIR__ . '/util.php')) {
    require_once __DIR__ . '/util.php';
  }
  ensure_core_schema($conn);
  if (function_exists('ensure_enrollment_schema')) {
    ensure_enrollment_schema($conn);
  }
  $GLOBALS['database_connection'] = $conn;
  return $conn;
}

function ensure_core_schema($conn) {
  mysqli_query($conn, "create table if not exists teacher(teacher_no char(10) primary key,password char(20) not null,teacher_name char(10) not null,teacher_contact char(20) not null) engine=InnoDB default charset=utf8mb4");
  mysqli_query($conn, "create table if not exists classes(class_no int auto_increment primary key,class_name char(20) not null unique,department_name char(20) not null) engine=InnoDB default charset=utf8mb4");
  mysqli_query($conn, "create table if not exists course(course_no int auto_increment primary key,course_name varchar(50) not null,up_limit int default 60,description text not null,status char(6) default '未审核',teacher_no char(10) not null,constraint course_teacher_fk foreign key(teacher_no) references teacher(teacher_no)) engine=InnoDB default charset=utf8mb4");
  mysqli_query($conn, "alter table course drop index teacher_no");
  mysqli_query($conn, "create table if not exists student(student_no char(11) primary key,password char(20) not null,student_name char(10) not null,contact char(20) not null,class_no int not null,constraint student_class_fk foreign key(class_no) references classes(class_no)) engine=InnoDB default charset=utf8mb4");
  mysqli_query($conn, "create table if not exists admin(admin_no char(10) primary key,password char(20) not null,admin_name char(10) not null) engine=InnoDB default charset=utf8mb4");
  mysqli_query($conn, "create or replace view course_teacher_view as select c.course_no,c.course_name,c.description,c.status,c.up_limit,t.teacher_name,t.teacher_contact,c.up_limit as available from course c join teacher t on c.teacher_no=t.teacher_no");
}

function close_connection() {
  if (isset($GLOBALS['database_connection']) && $GLOBALS['database_connection']) {
    mysqli_close($GLOBALS['database_connection']);
    $GLOBALS['database_connection'] = null;
  }
}
?>

