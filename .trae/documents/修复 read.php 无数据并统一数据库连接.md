## 问题原因
- 当前 `read.php` 连接的是 `course` 库并查询 `student` 表；该库里很可能没有数据（0 行），因此页面只显示表头。
- 近期我们把数据切到 `buchinirou`（或仍在旧库 `choose`）；`read.php`未使用统一连接入口，导致连错库。
- 列名也与页面表头不一致（输出 `password`），即使有数据也会显示异常。

## 快速验证
- 访问 `http://localhost/choose/php/db_status.php?db_name=course` 与 `http://localhost/choose/php/db_status.php?db_name=buchinirou` 对比各表行数。
- 在 Navicat 执行：
  - `SELECT COUNT(*) FROM course.student;`
  - `SELECT COUNT(*) FROM buchinirou.student;`
  - `SELECT DATABASE();` 确认当前库。

## 修复方案
1. 统一数据库连接
   - `read.php` 改为引入统一入口并使用 `get_connection()`，字符集统一 `utf8mb4`。
   - `php/config.local.php` 的 `DB_NAME` 设为 `buchinirou`，与 Navicat 连接一致。
2. 数据迁移与初始化
   - 访问 `http://localhost/choose/php/migrate_from_choose.php`，把旧库 `choose` 的核心表（teacher/classes/course/student/admin/enrollment）复制到 `buchinirou` 并重建视图。
   - 若报 `Unknown database`，在 Navicat手动执行：`CREATE DATABASE buchinirou DEFAULT CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci;`
3. 修正查询与展示
   - `read.php` 的查询改为与页面表头一致，如：`SELECT student_name, home_address, birth_date FROM student`，避免显示 `password`。

## 验证
- 访问 `http://localhost/choose/php/db_status.php?db_name=buchinirou`，确认 `student` 行数 > 0。
- 刷新 `http://localhost/choose/read.php`；应显示学生数据且列对齐。
- 用一个已注册账号登录，检查 `course_list.php`、`my_courses.php` 的课程与选课状态是否恢复。

## 可能异常与处理
- 权限不足导致自动建库失败：在 Navicat 用具有创建库权限的账号建库后再迁移。
- 乱码或空列：统一 `utf8mb4`，并确认列名与表结构一致。

## 交付
- 经您确认后：我会更新 `read.php` 接入统一连接、修正查询与字符集；如未迁移过数据则执行迁移脚本，并用诊断页与页面实际数据验证结果。