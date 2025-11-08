<?php

class Basemodel {
    protected $db;

    public function __construct() {


        $this->db = new Database();
        
    }

}
?>
