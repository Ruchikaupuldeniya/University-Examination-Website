<?php
$conn = new mysqli('localhost', 'root', '', 'exam_system');
if ($conn->connect_error) {
    die("Database error: " . $conn->connect_error);
}
?>
