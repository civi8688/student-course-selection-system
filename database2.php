<?php 
$database_connection = null;    	//MySQL服务器连接，全局变量
function get_connection(){
     $hostname = "localhost"; 		//数据库服务器主机�?,可以用IP代替
     $database = "choose"; 			//数据库名
     $username = "root"; 			//MySQL账户�?
     $password = "admin"; 			//root账号的密�?
     global $database_connection;	//使用该函数外的全�?变量$database_connection
     $database_connection = @mysqli_connect($hostname, $username, $password) or exit(mysql_error()); //连接数据库服务器
     mysqli_query($database_connection,"use choose");//选择数据库choose
     $sql="select * from student";
     mysqli_query($database_connection,$sql);
    //mysqli_query($database_connection,"select * from student");     
 }   
function close_connection(){
     global $database_connection;//使用该函数外的全�?变量$database_connection
     $database_connection = null;//将全�?变量$database_connection设置为null，关闭数据库服务器连�?
}
?>