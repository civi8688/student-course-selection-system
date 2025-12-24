use choose;
create table if not exists enrollment(
  id int auto_increment primary key,
  student_no char(11) not null,
  course_no int not null,
  created_at timestamp default current_timestamp,
  constraint enroll_student_fk foreign key(student_no) references student(student_no),
  constraint enroll_course_fk foreign key(course_no) references course(course_no),
  unique key uniq_student_course(student_no, course_no)
) engine=InnoDB default charset=utf8mb4;

create or replace view course_teacher_avail_view as
select 
  c.course_no,
  c.course_name,
  c.description,
  c.status,
  c.up_limit,
  t.teacher_name,
  t.teacher_contact,
  (c.up_limit - ifnull(e.enrolled, 0)) as available
from course c
join teacher t on c.teacher_no = t.teacher_no
left join (
  select course_no, count(*) as enrolled from enrollment group by course_no
) e on e.course_no = c.course_no;

