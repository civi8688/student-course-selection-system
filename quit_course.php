<?php
include_once("permission.php");
include_once("database.php");
if(is_student() || is_teacher()){
      get_connection();
      $course_no = $_GET["course_no"];
      if(isset($_GET["student_no"])){//老师取消学生的选课
           $student_no = $_GET["student_no"];
           //获取教师的工号
           $teacher_no = $_SESSION["account_no"];
           //判断该教师是否任教这门课程
           $select_sql = "select course_no from course where course_no=$course_no and teacher_no='$teacher_no'"; 
           $result_set = mysqli_query($database_connection,$select_sql);
           if(mysqli_num_rows($result_set)==0){
                $message = "您不是任课教师！";
                header("Location:index.php?message=$message");
                return;
           }
      }else{//学生取消自己的选课
           $student_no = $_SESSION["account_no"];
      }
      $sql = "delete from choose where student_no=$student_no and course_no=$course_no";
      mysqli_query($database_connection,$sql);
      $affected_rows = mysqli_affected_rows($database_connection,);
      close_connection();
      if($affected_rows>0){
           $message = "成功退选该课程！";
      }else{
           $message = "退选该课程失败！";
      }
      header("Location:index.php?message=$message");
      return;
}else{
     $message = "您不是学生或者任课教师！";
     header("Location:index.php?message=$message");
}
?>