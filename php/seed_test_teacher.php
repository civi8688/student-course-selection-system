<?php
require_once __DIR__ . '/db.php';
$conn = get_connection();
$sql = "INSERT IGNORE INTO teacher (teacher_no, password, teacher_name, teacher_contact) VALUES ('T999', '123456', 'TestTeacher', '1234567890')";
if (mysqli_query($conn, $sql)) {
    echo "Teacher added successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}
close_connection();
?>
