<?php
require_once 'Database.php';
require_once 'Student.php';

$db = new Database();
$conn = $db->connect();

$student = new Student($conn);
$student->id = $_GET['id'];

if($student->delete()){
    echo "Deleted";
}
?>