<?php
class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "scm_db";  

    public $db;

    public function __construct() {
        $this->connect();
    }

    public function connect() {
        $this->db = new mysqli($this->host, $this->username, $this->password, $this->dbname);
        if ($this->db->connect_error) {
            die("Kết nối thất bại: " . $this->db->connect_error);
        }
        return $this->db;
    }
}
?>