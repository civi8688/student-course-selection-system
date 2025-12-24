<?php
function ensure_enrollment_schema($conn) {
  $sql = "create table if not exists enrollment(\n    id int auto_increment primary key,\n    student_no char(11) not null,\n    course_no int not null,\n    created_at timestamp default current_timestamp,\n    constraint enroll_student_fk foreign key(student_no) references student(student_no),\n    constraint enroll_course_fk foreign key(course_no) references course(course_no),\n    unique key uniq_student_course(student_no, course_no)\n  ) engine=InnoDB default charset=utf8mb4";
  mysqli_query($conn, $sql);
}
?>

