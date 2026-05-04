<?php
class Student {
    private $conn;
    private $table = "students";

    public $id;
    public $name;
    public $email;
    public $registration_no;
    public $department;

    public function __construct($db){
        $this->conn = $db;
    }

    public function create(){
        $sql = "INSERT INTO {$this->table}
                (name,email,registration_no,department)
                VALUES ('$this->name','$this->email','$this->registration_no','$this->department')";
        return mysqli_query($this->conn, $sql);
    }

    public function read(){
        $sql = "SELECT * FROM {$this->table}";
        return mysqli_query($this->conn, $sql);
    }

    public function getOne(){
        $sql = "SELECT * FROM {$this->table} WHERE id=$this->id";
        return mysqli_fetch_assoc(mysqli_query($this->conn, $sql));

    public function update(){
        $sql = "UPDATE {$this->table} SET
                name='$this->name',
                email='$this->email',
                registration_no='$this->registration_no',
                department='$this->department'
                WHERE id=$this->id";
        return mysqli_query($this->conn, $sql);
    }

    public function delete(){
        $sql = "DELETE FROM {$this->table} WHERE id=$this->id";
        return mysqli_query($this->conn, $sql);
    }
}
?>