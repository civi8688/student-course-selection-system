<?php
include_once("database.php");
$account_no = $_POST["account_no"];
$new_password = $_POST["password"];
$role = $_POST["role"];
get_connection();
if($role=="student"){
     $role_name = "学生账户";
     $sql = "update student set password='$new_password' where student_no= '$account_no'";
}else if($role=="teacher"){
     $role_name = "教师账户";
     $sql = "update teacher set password=md5('$new_password') where teacher_no= '$account_no'";
}
$result_set = mysqli_query($database_connection,$sql);
$affected_rows = mysqli_affected_rows($database_connection);
close_connection();

if($affected_rows>0){
     $message = $role_name . "为" . $account_no ."的密码修改成功！<br/>";
}else{
     $message = $role_name . "为" . $account_no ."的账户不存在，或者新密码和旧密码相同！<br/>";
}
header("Location:index.php?message=$message");
?>