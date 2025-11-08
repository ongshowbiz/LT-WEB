<?php
// include_once __DIR__ . '/../config/database.php';

class Database {
    private $db;

    public function __construct() {
        global $db; 
        $this->db = $db;
    }

    public function query($sql) {
        $result = $this->db->query($sql);
        if (!$result) {
            die("Lỗi truy vấn: " . $this->db->error);
        }
        return $result;
    }

    public function prepare($sql) {
        return $this->db->prepare($sql);
    }

    public function getConnection() {
        return $this->db;
    }
}
?>
