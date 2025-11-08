<?php
class Session {
    public static function checkAdmin() {
        // session_start();
        if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_name'])) {
            header("Location: /scm/public/index.php?page=login");
            exit();
        }
    }
}
?>
