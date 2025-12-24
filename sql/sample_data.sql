use choose;
set names utf8mb4;

insert into classes(class_name, department_name) values
('软件工程一班','软件学院'),
('计算机一班','计算机学院')
on duplicate key update department_name=values(department_name);

insert into teacher(teacher_no, password, teacher_name, teacher_contact) values
('t001','123456','张涛','19998888888'),
('t002','123456','贾勇','19971427662'),
('t003','123456','刘涛','19971427665'),
('t004','123456','袁海林','19971427667'),
('t005','123456','张三','1234564789'),
('t006','123456','邓云杰','18986862000'),
('t008','123456','henry','456456')
on duplicate key update teacher_name=values(teacher_name), teacher_contact=values(teacher_contact);

alter table course add fulltext idx_course_fulltext(course_name, description);

insert into course(course_name, up_limit, description, status, teacher_no) values
('Java', 60, 'Java课程简介', '已审核', 't001'),
('Python程序设计', 150, 'Python程序设计课程简介', '已审核', 't002'),
('MySQL数据库', 60, 'MySQL数据库课程简介', '已审核', 't003'),
('C语言程序设计', 60, 'C语言程序设计课程简介', '已审核', 't004'),
('大学物理', 60, '大学物理课程简介', '已审核', 't005'),
('高等数学', 60, '高等数学课程简介', '已审核', 't006'),
('数据结构与算法', 230, '数据结构与算法课程简介', '已审核', 't008');

insert into admin(admin_no, password, admin_name) values
('admin','admin123','管理员')
on duplicate key update admin_name=values(admin_name);
