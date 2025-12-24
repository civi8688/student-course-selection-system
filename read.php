<?php
$mysqli = new mysqli('127.0.0.1','root','wanxin1234','buchinirou',3306);
if ($mysqli->connect_error) { echo '连接失败: ' . htmlspecialchars($mysqli->connect_error); exit; }
$mysqli->set_charset('utf8mb4');
$res = $mysqli->query('SELECT student_name, password FROM student');
if (!$res) { echo '查询失败: ' . htmlspecialchars($mysqli->error); exit; }

echo "<table border='1' width='350'>\n        <tr>\n            <th>姓名</th>\n            <th>出生年月</th>\n        </tr>";

while ($row = $res->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['password']) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
