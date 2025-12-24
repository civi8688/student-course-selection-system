<?php
include_once("database.php");
//$course_name = $_POST["course name"];
$course_name = $_POST["course_name"];

$up_limit = $_POST["up_limit"];
$description = $_POST["description"];
$teacher_no = $_POST["teacher_no"];
$available = $up_limit;
$insert_sql = "insert into course values (null,'$course_name',$up_limit,'$available','$description','未审核','$teacher_no')";
get_connection();
mysqli_query($database_connection,$insert_sql);
$affected_rows = mysqli_affected_rows($database_connection,);
close_connection();
if($affected_rows>0){
     $message = "课程添加成功！";
}else{
     $message = "一个教师只能申报一门课程，课程添加失败！";
}
header("Location:index.php?message=$message");
?>