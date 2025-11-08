<?php

// 1️⃣ Thiết lập múi giờ & charset
date_default_timezone_set('Asia/Ho_Chi_Minh');
header('Content-Type: text/html; charset=UTF-8');

// 2️⃣ Bảo mật session (chỉ khởi tạo 1 lần)
if (session_status() === PHP_SESSION_NONE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
    $host = preg_replace('/:\d+$/', '', $host);

    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_secure', $secure ? '1' : '0');
    ini_set('session.cookie_httponly', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => $host,
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);

    session_start();
}

// 3️⃣ Cấu hình hằng số kết nối DB
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'scm_db');

// 4️⃣ Kết nối Database toàn cục
$__db_path = __DIR__ . '/../connect/database.php';
if (file_exists($__db_path)) {
    // require_once $__db_path;

} else {

    die('❌ Không tìm thấy file database.php trong thư mục connect/');

}

// Đảm bảo biến $db tồn tại để Database class sử dụng
global $db;
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_error) {
    die("❌ Kết nối database thất bại: " . $db->connect_error);
}
$db->set_charset("utf8mb4");

// 5️⃣ Include các file nền tảng
// BÂY GIỜ MỚI NẠP CÁC CLASS
require_once $__db_path; // <-- NẠP class Database (vì $__db_path đã được gán ở trên)
require_once __DIR__ . '/../connect/bmodel.php';     // BaseModel
require_once __DIR__ . '/../connect/checkAdmin.php'; // Session::checkAdmin()


// 6️⃣ Bảo mật header cơ bản
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');
header('X-XSS-Protection: 1; mode=block');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// 7️⃣ Chặn truy cập trực tiếp
if (basename($_SERVER['PHP_SELF']) === 'init.php') {
    http_response_code(403);
    exit('Forbidden');
}
?>
