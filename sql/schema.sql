drop database if exists choose;
create database if not exists choose default character set utf8mb4;
use choose;
set names utf8mb4;

create table teacher(
  teacher_no char(10) primary key,
  password char(20) not null,
  teacher_name char(10) not null,
  teacher_contact char(20) not null
) engine=InnoDB default charset=utf8mb4;

create table classes(
  class_no int auto_increment primary key,
  class_name char(20) not null unique,
  department_name char(20) not null
) engine=InnoDB default charset=utf8mb4;

create table course(
  course_no int auto_increment primary key,
  course_name char(10) not null,
  up_limit int default 60,
  description text not null,
  status char(6) default '未审核',
  teacher_no char(10) not null unique,
  constraint course_teacher_fk foreign key(teacher_no) references teacher(teacher_no)
) engine=InnoDB default charset=utf8mb4;

create table student(
  student_no char(11) primary key,
  password char(20) not null,
  student_name char(10) not null,
  contact char(20) not null,
  class_no int not null,
  constraint student_class_fk foreign key(class_no) references classes(class_no)
) engine=InnoDB default charset=utf8mb4;

create table admin(
  admin_no char(10) primary key,
  password char(20) not null,
  admin_name char(10) not null
) engine=InnoDB default charset=utf8mb4;

create or replace view course_teacher_view as
select 
  c.course_no,
  c.course_name,
  c.description,
  c.status,
  c.up_limit,
  t.teacher_name,
  t.teacher_contact,
  c.up_limit as available
from course c
join teacher t on c.teacher_no = t.teacher_no;
