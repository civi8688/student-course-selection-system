<?php
include_once("database.php");
include_once("permission.php");
if(!is_admin()){
      $message = "您无权审核课程！<br/>";
      header("Location:index.php?message=$message");
      return;
}else{
      $course_no = $_GET["course_no"];//对哪一门课程审核
      $sql = "update course set status='已审核' where course_no=$course_no and status='未审核'";
      get_connection();
      mysqli_query($database_connection,$sql);
      $affected_rows = mysqli_affected_rows($database_connection);
      close_connection();
      if($affected_rows>0){
           $message = "课程号为：".$course_no."的课程已经成功审核！";
      }else{
           $message = "课程号为：".$course_no."的课程审核失败！";
      }
      header("Location:index.php?message=$message");
}
?>