<?php
class Database {
    private $host = "localhost";
    private $db_name = "student_management";
    private $username = "root";
    private $password = "";
    public $conn;

    public function connect(){
        $this->conn = mysqli_connect(
            $this->host,
            $this->username,
            $this->password,
            $this->db_name
        );

        if(!$this->conn){
            die("Connection failed");
        }

        return $this->conn;
    }
}
?>