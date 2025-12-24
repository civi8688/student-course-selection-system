drop database if exists choose;
create database if not exists choose charset=gbk;
use choose;
set names gbk;
create table teacher(
teacher_no char(10) primary key,
teacher_name char(10) not null,			#教师姓名不允许为空
teacher_contact char(20) not null			#教师联系方式名不允许为空
)engine=InnoDB charset=gbk;
create table classes(
class_no int auto_increment primary key,
class_name char(20) not null unique,		#班级名不允许为空，且不允许重复
department_name char(20) not null			#院系名不允许为空
)engine=InnoDB charset=gbk;
create table course(
course_no int auto_increment primary key,
course_name char(10) not null, 			#课程名允许重复
up_limit int default 60,					#课程上限设置默认值为60
description text not null,				#课程的描述信息为文本字符串text，且不能为空
status char(6) default '未审核',			#课程状态的默认值为“未审核”
teacher_no char(10) not null unique,		#唯一性约束实现教师与课程之间的1:1关系
constraint course_teacher_fk foreign key(teacher_no) references teacher(teacher_no)
)engine=InnoDB charset=gbk;
create table student(
student_no char(11) primary key,		#学号不允许重复
student_name char(10) not null,		#学生姓名不允许为空
student_contact char(20) not null,		#学生联系方式不允许为空
class_no int ,						#学生的班级允许为空
constraint student_class_fk foreign key (class_no) references classes(class_no)
)engine=InnoDB charset=gbk;
create table choose(
choose_no int auto_increment primary key,
student_no char(11) not null,			#学生学号不允许为空
course_no int not null, 				#课程号不允许为空
score tinyint unsigned null,
create_time timestamp not null default current_timestamp,
update_time timestamp null default null on update current_timestamp,
constraint choose_student_fk foreign key(student_no) references student(student_no),
constraint choose_course_fk foreign key(course_no) references course(course_no)
)engine=InnoDB charset=gbk;

alter table course add fulltext index course_fulltext (course_name,description) with parser ngram;


use choose;
drop view if exists available_course_view;
create view available_course_view
as
select course.course_no,course_name,teacher_name,
up_limit,count(*) as student_num,up_limit-count(*) available
from choose join course on choose.course_no=course.course_no
join teacher on teacher.teacher_no=course.teacher_no
group by course_no
union all
select course.course_no,course_name,teacher_name,up_limit,0,up_limit
from course join teacher on teacher.teacher_no=course.teacher_no
where not exists (
select * from choose where course.course_no=choose.course_no
);

alter table course add available int default 0;

select course_no,course_name,up_limit,available from course;

select course_no,course_name,up_limit,available from course;

create view course_teacher_view as
select course_no,course_name,up_limit,description,teacher. teacher_no, teacher_name,teacher_contact,available,status
from course join teacher on course.teacher_no=teacher.teacher_no;



alter table student add password char(32) not null after student_no;
alter table teacher add password char(32) not null after teacher_no;
drop temporary table if exists password_temp;
create temporary table password_temp select student_no s_no, md5(student_no) pwd from student;
update student set password=(
select pwd
from password_temp
where student_no=s_no
);
drop temporary table if exists password_temp;
update teacher s set s.password =(
select md5(u.teacher_no) 
from 
(select teacher_no from teacher) u
where s.teacher_no=u.teacher_no
);







delimiter $$
create trigger course_insert_before_trigger before insert on course for each row
begin
if(new.up_limit=60 || new.up_limit=150 || new.up_limit=230) then
set new.up_limit = new.up_limit;
else signal sqlstate 'ERROR' set message_text = 'up_limit取值只能是60、150和230';
end if;
end;
$$
delimiter ;

delimiter $$
create trigger course_update_before_trigger before update on course for each row
begin
if(new.up_limit!=60 || new.up_limit!=150 || new.up_limit!=230) then
set new.up_limit = old.up_limit;
end if;
end;
$$
delimiter ;

delimiter $$
create trigger choose_insert_before_trigger before insert on choose for each row
begin
update course set available=available-1 where course_no=new.course_no;
end;
$$
delimiter ;
delimiter $$
create trigger choose_delete_before_trigger before delete on choose for each row
begin
update course set available=available+1 where course_no=old.course_no;
end;
$$
delimiter ;

delimiter $$
create procedure get_teacher_course_proc(in t_no char(11))
reads sql data
begin
select
course_no,course_name,teacher_name,teacher_contact,status,description
from teacher join course on course.teacher_no=teacher.teacher_no
where teacher.teacher_no=t_no;
end
$$
delimiter ;
delimiter $$
create procedure get_student_course_proc(in s_no char(11))
reads sql data
begin
select 
choose.course_no,course_name,teacher_name,teacher_contact,description,create_time,
update_time
from choose join course on course.course_no=choose.course_no
join teacher on teacher.teacher_no=course.teacher_no
where student_no=s_no;
end
$$
delimiter ;
delimiter $$
create procedure get_course_student_proc(in c_no int)
reads sql data
begin
select department_name,class_name,student.student_no,student_name,student_contact
from student join classes on student.class_no=classes.class_no
join choose on student.student_no=choose.student_no
where course_no=c_no
order by department_name,class_name,student_no;
end
$$
delimiter ;

use choose;
drop procedure if exists choose_proc;
delimiter $$
create procedure choose_proc(in s_no char(11) character set gbk,in c_no int,out state int)
modifies sql data
begin
     declare s1 int;
     declare s2 int;
     declare s3 int;
     declare status char(8) character set gbk;
     declare exit handler for 1452
          begin
          set state = -4;
          rollback;
     end;
     set state= 0;
     set status='未审核';
     select count(*) into s1 from choose where student_no=s_no and course_no=c_no ;
     if(s1>=1) then 
          set state = -1; 
     else
          select count(*) into s2 from choose where student_no=s_no;
          if(s2>=2) then 
               set state = -2;
          else
               start transaction;
               select state into status from course where course_no=c_no;
               select available into s3 from course where course_no=c_no for update;
               if(s3=0 || status='未审核') then 
                    set state = -3;
               else
                    insert into choose(choose_no,student_no,course_no) values(null,s_no,c_no);
                    set state = last_insert_id();
               end if;
               commit;
          end if;
     end if;
end
$$
delimiter ;


delimiter $$
create procedure replace_course_proc(in s_no char(11) character set gbk,in c_before int,in c_after int,out state int)
modifies sql data
begin
     declare s int;
     declare status char(8) character set gbk;
     declare exit handler for 1452
     begin
          set state = -4;
          rollback;
     end;
     declare exit handler for 1213
     begin
         rollback;
     end;
     declare exit handler for 1205
     begin
         rollback;
     end;
     set state = 0;
     set status='未审核';
     if(c_before=c_after) then 
          set state = -1; 
     else
          start transaction;
          select state into status from course where course_no=c_after;
          select available into s from course where course_no=c_after for update;
          if(s=0 || status='未审核') then
               set state = -2;
          elseif(state=0) then
               update choose set course_no=c_after where student_no=s_no and course_no=c_before;
               update course set available=available+1 where course_no=c_before;
               update course set available=available-1 where course_no=c_after;
               set state = c_after;
          end if;
          commit;
     end if;
end
$$
delimiter ;

create table admin(
admin_no char(10) primary key,
password char(32) not null,
admin_name char(10)
)engine=InnoDB charset=gbk;
insert into admin values('admin',md5('admin'),'管理员');
