<?php
include_once __DIR__ . '/../../connect/bmodel.php';
class dbadmin extends Basemodel{


    public function __construct() {
        parent::__construct();
    }

    public function logoutCustomer() {
        // Đảm bảo session đã được khởi động trước khi hủy
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Xóa tất cả các biến session của khách hàng
        unset(
            $_SESSION['customer_id'], 
            $_SESSION['customer_name'], 
            $_SESSION['customer_fullname'], 
            $_SESSION['customer_email'], 
            $_SESSION['customer_phone'],
            $_SESSION['cart'] // Đừng quên xóa cả giỏ hàng
        );

        // Hủy session
        session_destroy();
    }


    public function loginCustomer($username, $password) {
        $conn = $this->db->getConnection();
        $username_safe = $conn->real_escape_string($username);
        $sql = "SELECT customer_id, customer_name, customer_fullname, customer_email, customer_phone, customer_password 
                FROM Customers 
                WHERE customer_name = '{$username_safe}'";
        
        // $this->db->query là hàm query từ class Database của bạn
        $result = $this->db->query($sql);
        if (!$result) {
            return 'database_error';
        }

    if ($result->num_rows === 1) {
        // Tìm thấy người dùng, lấy thông tin
        $user = $result->fetch_assoc();

        // So sánh mật khẩu người dùng nhập với mật khẩu đã mã hóa trong database
        // vì mã hoám mật khẩu nên nó sẽ rất dài, hàm password_verify() so sánh mật khẩu bạn nhập với chuỗi bị cắt ngắn này và kết quả sẽ luôn là false (sai)
        if (password_verify($password, $user['customer_password'])) {
            // Mật khẩu khớp! Đăng nhập thành công.

            // Lưu thông tin vào session
            $_SESSION['customer_id'] = $user['customer_id'];
            $_SESSION['customer_name'] = $user['customer_name'];
            $_SESSION['customer_fullname'] = $user['customer_fullname'];
            $_SESSION['customer_email'] = $user['customer_email'];
            $_SESSION['customer_phone'] = $user['customer_phone'];

            // Khởi tạo giỏ hàng nếu chưa có
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = array();
            }
            
            // Kiểm tra xem có redirect không
            if (isset($_GET['redirect'])) {
                $redirect = $_GET['redirect'];
                
                if ($redirect == 'cart') {
                    header("Location: cart.php");
                } else {
                    header("Location: index.php?page=" . $redirect);
                }
            } else {
                // Mặc định chuyển về trang sản phẩm
                header("Location: index.php?page=home");
            }
            exit();
            
            } else {
            // Mật khẩu không khớp
            header("Location: Login2.0.php?error=wrong_password");
            exit();
            }
        } else {
        // Không tìm thấy người dùng
        header("Location: Login2.0.php?error=user_not_found");
        exit();
        }
    }

    public function registerCustomer($name, $fullname, $email, $phone, $address, $pass){
    
    $conn = $this->db->getConnection();
        
        // 1. Kiểm tra email trùng
        // Làm sạch email trước khi đưa vào câu SQL
        $email_safe = $conn->real_escape_string($email);
        
        $sql_check = "SELECT customer_id FROM Customers WHERE customer_email = '{$email_safe}'";
        
        $result_check = $this->db->query($sql_check);

        if (!$result_check) {
            return 'Lỗi máy chủ (1).';
        }

        if ($result_check->num_rows > 0) {
            return 'email_exists'; // Email đã tồn tại
        }
        
        // 2. Mã hóa mật khẩu (Bắt buộc phải giữ lại)
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
        if (!$hashed_password) {
            return 'Lỗi máy chủ (2).';
        }

        // 3. Làm sạch tất cả các dữ liệu còn lại
        $name_safe = $conn->real_escape_string($name);
        $fullname_safe = $conn->real_escape_string($fullname);
        $phone_safe = $conn->real_escape_string($phone);
        $address_safe = $conn->real_escape_string($address);
        // $email_safe đã làm sạch ở trên
        
        // 4. Lưu vào DB (nối chuỗi đã làm sạch)
        $sql_insert = "INSERT INTO Customers (
                            customer_name,
                            customer_fullname,
                            customer_password,
                            customer_email,
                            customer_phone,
                            customer_address
                        ) VALUES (
                            '{$name_safe}', 
                            '{$fullname_safe}', 
                            '{$hashed_password}', 
                            '{$email_safe}', 
                            '{$phone_safe}', 
                            '{$address_safe}'
                        )";

        if ($this->db->query($sql_insert)) {
            return true; // Đăng ký thành công
        } else {
            // Hiển thị lỗi SQL nếu có (chỉ để debug, nên tắt khi public)
            // return 'register_failed: ' . $conn->error; 
            return 'register_failed';
        }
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