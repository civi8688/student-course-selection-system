<?php
include_once("permission.php");
include_once("database.php");
if(is_admin()){
     $sql = "select * from course_teacher_view where up_limit-available<30";
     get_connection();
     $result_set = mysqli_query($database_connection,$sql);
     $rows = mysqli_num_rows($result_set);
     if($rows==0){
          $message = "暂无信息！";
          header("Location:index.php?message=$message");
          return;
     }else{
          echo "<table><tr><th>课号</th><th>课程名</th><th>人数上限</th><th>任课教师</th><th>联系方式</th><th>可选人数</th><th>课程状态</th><th>操作</th></tr>";
          while($course_teacher=mysqli_fetch_array($result_set)){
               echo "<tr>";
               $course_no = $course_teacher["course_no"];
               $course_name = $course_teacher["course_name"];
               $description = $course_teacher["description"];
               $status = $course_teacher["status"];
               echo "<td>".$course_no."</td>";
               echo "<td><a href='#' title=$description>".$course_name."</a></td>";
               echo "<td>".$course_teacher["up_limit"]."</td>";
               echo "<td>".$course_teacher["teacher_name"]."</td>";
               echo "<td>".$course_teacher["teacher_contact"]."</td>";
               echo "<td>".$course_teacher["available"]."</td>";
               echo "<td>".$course_teacher["status"]."</td>";
               echo "<td bgcolor='#F0F0F0'><a href=index.php?url=delete_course.php&course_ no=$course_no>"."删除该课程"."</a></td>";
               echo "</tr>";
          }
     }
}else{
     $message = "您不是管理员！";
     header("Location:index.php?message=$message");
}
?>