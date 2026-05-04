<?php
require_once 'Database.php';
require_once 'Student.php';

$db = new Database();
$conn = $db->connect();

$student = new Student($conn);
$student->id = $_GET['id'];

$data = $student->getOne();

if(isset($_POST['update'])){
    $student->name = $_POST['name'];
    $student->email = $_POST['email'];
    $student->registration_no = $_POST['reg'];
    $student->department = $_POST['dept'];

    if($student->update()){
        echo "Updated";
    }
}
?>

<form method="POST">
Name: <input value="<?= $data['name'] ?>" name="name"><br>
Email: <input value="<?= $data['email'] ?>" name="email"><br>
Reg: <input value="<?= $data['registration_no'] ?>" name="reg"><br>
Dept: <input value="<?= $data['department'] ?>" name="dept"><br>
<button name="update">Update</button>
</form>