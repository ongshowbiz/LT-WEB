<?php
include_once __DIR__ . '/../../connect/bmodel.php';
class dbadmin extends Basemodel{
    private $table = "Admin";

    public function __construct() {
        parent::__construct();
    }

    public function loginAdmin($username, $password) { 
        if(empty($username) || empty($password)) {
        return "Username và password không được để trống";
    }
        
        $sql = "SELECT admin_id, admin_name, password, status FROM {$this->table} WHERE admin_name = '{$username}' LIMIT 1";
        
        $res = $this->db->query($sql);

        if (!$res) {
            return "Lỗi truy vấn CSDL: " . $this->db->error;
        }

        if ($res->num_rows === 0) {
            return "Không tìm thấy tài khoản admin.";
        }

        $admin = $res->fetch_assoc();

        if ($admin['status'] !== 'active') {
            return "Tài khoản không hoạt động.";
        }

        if ($password !== $admin['password']) {
            return "Sai mật khẩu.";
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['admin_name'];

        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';


        $admin_id_safe = (int)$admin['admin_id'];

        $upd_sql = "UPDATE {$this->table} 
                    SET last_login = NOW(), last_ip = '{$ip}', admin_agent = '{$ua}' 
                    WHERE admin_id = {$admin_id_safe}";
        
        $this->db->query($upd_sql); 

        return $admin;
    }

    public function addPurchase($admin_id, $supplier_id, $brand, $total, $items) {
        $purchase_date = date('Y-m-d');

        // CẢNH BÁO: Lỗ hổng SQL Injection
        $supplier_id_safe = (int)$supplier_id;
        $admin_id_safe = (int)$admin_id;
        $total_safe = (float)$total;

        $sql = "
            INSERT INTO Purchase (supplier_id, admin_id, purchase_date, brand, total, purchase_status)
            VALUES ({$supplier_id_safe}, {$admin_id_safe}, '{$purchase_date}', '{$brand}', {$total_safe}, 'incomplete')
        ";
        
        if (!$this->db->query($sql)) {
            return false;
        }
        
        $purchase_id = $this->db->insert_id;

        if ($purchase_id <= 0) {
            return false;
        }


        $purchase_id_safe = (int)$purchase_id;
        foreach ($items as $it) {
            $product_id_safe = (int)$it['product_id'];
            $quantity_safe = (int)$it['quantity'];
            $price_safe = (float)$it['price'];

            $item_sql = "
                INSERT INTO Purchase_Items (purchase_id, product_id, quantity, price)
                VALUES ({$purchase_id_safe}, {$product_id_safe}, {$quantity_safe}, {$price_safe})
            ";
            $this->db->query($item_sql); 
        }

        return true;
    }


    public function getSuppliers() {
        return $this->db->query("SELECT supplier_id, supplier_name FROM Suppliers WHERE status = 'active'");
    }


    public function getProducts($type_id, $limit, $offset) {
        
        // Hàm này an toàn vì chỉ dùng (int)
        $type_id_safe = (int)$type_id;
        $limit_safe = (int)$limit;
        $offset_safe = (int)$offset;

        $sql = "
            SELECT 
                p.product_id, p.product_name, p.price, p.brand, p.quantity, 
                pt.type_name 
            FROM Products p
            LEFT JOIN Product_types pt ON p.product_type_id = pt.product_type_id
        ";

        if ($type_id_safe > 0) {
            $sql .= " WHERE p.product_type_id = {$type_id_safe}";
        }

        $sql .= " ORDER BY p.product_id ASC LIMIT {$limit_safe} OFFSET {$offset_safe}";

        return $this->db->query($sql);
    }


    public function getProductTypes() {
        return $this->db->query("SELECT product_type_id, type_name FROM Product_types WHERE status='active' ORDER BY type_name");
    }


    public function countProducts($type_id) {
        

        $type_id_safe = (int)$type_id;
        $sql = "";

        if ($type_id_safe > 0) {
            $sql = "SELECT COUNT(*) AS total FROM Products WHERE product_type_id = {$type_id_safe}";
        } else {
            $sql = "SELECT COUNT(*) AS total FROM Products";
        }

        $result = $this->db->query($sql);
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }


    public function getProductById($product_id) {
        

        $product_id_safe = (int)$product_id;
        $sql = "SELECT * FROM Products WHERE product_id = {$product_id_safe}";
        
        $result = $this->db->query($sql);
        return $result->fetch_assoc();
    }


    public function getAllPurchases() {
        $sql = "
            SELECT p.purchase_id, s.supplier_name, p.purchase_date, p.total, p.purchase_status
            FROM Purchase p
            JOIN Suppliers s ON p.supplier_id = s.supplier_id
            ORDER BY p.purchase_id DESC
        ";
        return $this->db->query($sql);
    }


    public function addProduct($name, $description, $price, $stock, $brand, $product_type_id) {
        

        $price_safe = (float)$price;
        $stock_safe = (int)$stock;
        $type_id_safe = (int)$product_type_id;

        $sql = "
            INSERT INTO Products (product_name, description, price, quantity, brand, product_type_id)
            VALUES ('{$name}', '{$description}', {$price_safe}, {$stock_safe}, '{$brand}', {$type_id_safe})
        ";
        
        return $this->db->query($sql);
    }

    public function updateProduct($product_id, $name, $description, $price, $stock, $brand, $product_type_id) {

        $product_id_safe = (int)$product_id;
        $price_safe = (float)$price;
        $stock_safe = (int)$stock;
        $type_id_safe = (int)$product_type_id;

        $sql = "
            UPDATE Products 
            SET product_name = '{$name}', 
                description = '{$description}', 
                price = {$price_safe}, 
                quantity = {$stock_safe}, 
                brand = '{$brand}', 
                product_type_id = {$type_id_safe}
            WHERE product_id = {$product_id_safe}
        ";
        
        return $this->db->query($sql);
    }


    public function deleteProduct($product_id) {
        

        $product_id_safe = (int)$product_id;
        $sql = "DELETE FROM Products WHERE product_id = {$product_id_safe}";
        
        return $this->db->query($sql);
    }

    public function logoutAdmin() {
        unset($_SESSION['admin_id'], $_SESSION['admin_name']);
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
    }
}
?>