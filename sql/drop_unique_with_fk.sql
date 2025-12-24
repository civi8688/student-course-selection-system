ALTER TABLE course DROP FOREIGN KEY course_teacher_fk;
ALTER TABLE course DROP INDEX teacher_no;
ALTER TABLE course ADD INDEX idx_course_teacher_no (teacher_no);
ALTER TABLE course ADD CONSTRAINT course_teacher_fk FOREIGN KEY (teacher_no) REFERENCES teacher(teacher_no);
