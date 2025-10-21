<?php
session_start();

if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit;
} elseif (isset($_SESSION['student_id'])) {
    header("Location: student/dashboard.php");
    exit;
} else {
    echo "<h2>Welcome to School Management System</h2>";
    echo "<p><a href='admin/login.php'>Admin Login</a> | <a href='student/login.php'>Student Login</a></p>";
}
?>
