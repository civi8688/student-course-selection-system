<?php 
include_once("permission.php");
if(!is_admin()){
        $message =  "只有管理员才权限可以备份数据";
        header("Location:index.php?message=$message");
        return;
}
?>
<?php
//设置PHP程序的时区
date_default_timezone_set("Asia/Shanghai");
// 获取当前程序所在的绝对目录
$current_dir = dirname(__FILE__); 
//获取用户名密码配置文件的目录 
$ini_dir = $current_dir . "\\choose.ini";

$bakup_file_name = $current_dir ."\\bak" . date("_Y_m_d_H_i_s") .".sql";
$mysqldump_exec = "mysqldump  --defaults-file=$ini_dir  -t --ignore-table=choose.admin --skip-triggers   --default-character-set=gbk  choose > $bakup_file_name";
exec($mysqldump_exec);
$message =  "备份成功！备份文件是：".$bakup_file_name;
header("Location:index.php?message=$message");   
?>