<?php
include_once("permission.php");
if(!is_admin()){ 
       $message =  "只有管理员才权限可以恢复数据";
       header("Location:index.php?message=$message");   
       return;
}
?>
<form method="post">
选择已经备份的副本文件：<input type="file" name="bakup_file_name"/><br/>
<input type="submit" value="恢复数据"/>
</form>
<?php
if(isset($_POST['bakup_file_name'])){
       $bakup_file_name = $_POST['bakup_file_name'];
       // 获取当前程序所在的绝对目录
       $current_dir = dirname(__FILE__); 
       //获取用户名密码配置文件的目录 
       $ini_dir = $current_dir . "\\choose.ini";
       $choose_sql_dir = $current_dir . "\\choose.sql";
       $rebuild_database = "mysql --defaults-file=$ini_dir --default-character-set=gbk choose < $choose_sql_dir";
       $restore_sql_dir = $current_dir . "\\" . $bakup_file_name;
       $restore_data = "mysql --defaults-file=$ini_dir --default-character-set=gbk choose < $restore_sql_dir";
       exec($rebuild_database);
       $message = "成功重建choose数据库、表、存储过程、触发器、视图，以及admin表！<br/>";
       $message = $message . "本次恢复数据，使用的备份文件是：".$bakup_file_name."<br/>";
       exec($restore_data);
       $message = $message . "成功恢复choose数据库数据！<br/>";
       header("Location:index.php?message=$message"); 
}
?>