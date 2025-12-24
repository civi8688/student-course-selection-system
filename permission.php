<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function is_login() {
  return isset($_SESSION['role']) && isset($_SESSION['id']);
}
function is_student() {
  return isset($_SESSION['role']) && $_SESSION['role'] === 'student';
}
function is_teacher() {
  return isset($_SESSION['role']) && $_SESSION['role'] === 'teacher';
}
function is_admin() {
  return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
?>
