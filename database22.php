<?php 
function get_connection(){
	$hostname = "localhost"; //数据库服务器主机名,可以用IP代替
	$username = "root"; 	//MySQL账户名
	$password = "admin"; 	//root账号的密码
	$database = "newchoose"; 	//数据库名
    global $database_connection;
    $database_connection
    $database_connection = @mysqli_connect($hostname, $username, $password) or exit(mysql_error()); //杩炴帴鏁版嵁搴撴湇鍔″櫒
    mysqli_query($database_connection,"use newchoose");//閫夋嫨鏁版嵁搴揷hoose

	//$database_connection = @mysqli_connect($hostname, $username, $password)
	//	or die('Could not connect: ' . mysql_error()); //连接数据库服务器
	//mysqli_query("set names 'gbk'", $connection);//设置字符集
	//@mysqli_select_db($database, $connection) or die('Could not select database.');
	//return $connection;
    $sql="select * from student";
    mysqli_query($database_connection,$sql);

}
function close_connection($connection){
	global $database_connection;//浣跨敤璇ュ嚱鏁板鐨勫叏灞?鍙橀噺$database_connection
     $database_connection = null;//灏嗗叏灞?鍙橀噺$database_connection璁剧疆涓簄ull锛屽叧闂暟鎹簱鏈嶅姟鍣ㄨ繛鎺?
	//mysql_close($connection);		// 关闭数据库服务器连接
}
?>

