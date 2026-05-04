<?php
require_once 'Database.php';
require_once 'Student.php';

$db = new Database();
$conn = $db->connect();

$student = new Student($conn);

if(isset($_POST['submit'])){
    $student->name = $_POST['name'];
    $student->email = $_POST['email'];
    $student->registration_no = $_POST['reg'];
    $student->department = $_POST['dept'];

    if($student->create()){
        echo "Student Added";
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Reg No: <input type="text" name="reg"><br>
    Dept: <input type="text" name="dept"><br>
    <button name="submit">Add</button>
</form>