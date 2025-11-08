<?php
require_once __DIR__ . '/../../models/customer/customer.php';
session_start();

class CustomerController {
    private $model;

    public function __construct() {

        $this->model = new dbadmin();
    }

    // ==============================
    // 🏠 Trang chủ admin
    // ==============================
    public function home() {
    

        $PUBLIC_URL = '/scm/public/';
        $ASSETS_URL = '/scm/public/';


        include __DIR__ . '/../../views/CUSTOMER/dashboard.php';
    }

    // ==============================
    // 📞 Trang liên hệ
    // ==============================
    public function contact() {



        $PUBLIC_URL = '/scm/public/';
        $ASSETS_URL = '/scm/public/';

        include __DIR__ . '/../../views/CUSTOMER/pages/contact.php';
    }

    public function intro(){

        $PUBLIC_URL = '/scm/public/';
        $ASSETS_URL = '/scm/public/';

        include __DIR__ . '/../../views/CUSTOMER/pages/about.php';
    }

    // ==============================
    // 🔐 Đăng nhập customer
    // ==============================
    public function login() {
    if (session_status() === PHP_SESSION_NONE) session_start();
        $msg_error = ""; // Biến để truyền lỗi xuống view

        $PUBLIC_URL = '/scm/public/'; 
        $ASSETS_URL = '/scm/public/';


        if (!empty($_SESSION['customer_id'])) {
            header("Location: index.php?page=home");
            exit;
        }


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customer_name = trim($_POST['username']); // Tên đăng nhập từ form
            $password = $_POST['password'];

            // Gọi hàm loginCustomer đã sửa
            $res = $this->model->loginCustomer($customer_name, $password);

            if (is_array($res)) {
                // Đăng nhập thành công, $res là mảng thông tin user
                session_regenerate_id(true);
                $_SESSION['customer_id'] = $res['customer_id'];
                $_SESSION['customer_name'] = $res['customer_name'];
                $_SESSION['customer_fullname'] = $res['customer_fullname'];

                header("Location: index.php?page=home"); // Chuyển về trang chủ
                exit;
            } else {
                // Đăng nhập thất bại, $res là string lỗi
                // Gán lỗi để hiển thị trên view
                if ($res === 'wrong_password') {
                    $msg_error = 'Sai mật khẩu, vui lòng thử lại.';
                } else if ($res === 'user_not_found') {
                    $msg_error = 'Tài khoản không tồn tại.';
                } else {
                    $msg_error = 'Đã xảy ra lỗi. Vui lòng thử lại.';
                }
            }
        }

        include __DIR__ . '/../../views/CUSTOMER/login2.0.php';
    }

public function register() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $msg_error = ""; // Biến cho thông báo lỗi

        $PUBLIC_URL = '/scm/public/'; 
        $ASSETS_URL = '/scm/public/';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lấy dữ liệu từ form
            $name = trim($_POST['username']);
            $fullname=trim($_POST['customer_fullname']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);
            $address = trim($_POST['address']);
            $pass = $_POST['password'];
            $confirm_pass = $_POST['confirm-password'];

            // === Validate dữ liệu ===
            if (empty($name) || empty($fullname) || empty($email) || empty($phone) || empty($address) || empty($pass)) {
                $msg_error = 'Vui lòng điền đầy đủ thông tin.';
            } elseif ($pass !== $confirm_pass) {
                $msg_error = 'Mật khẩu xác nhận không khớp.';
            } elseif (strlen($pass) < 8) {
                // Bạn có thể giữ check này hoặc dựa vào JS, nhưng server-side check luôn an toàn hơn
                $msg_error = 'Mật khẩu phải có ít nhất 8 ký tự.'; 
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $msg_error = 'Email không hợp lệ.';
            } else {
                // Nếu dữ liệu hợp lệ, gọi model để đăng ký
                $res = $this->model->registerCustomer($name, $fullname ,$email, $phone, $address, $pass);

                if ($res === true) {
                    // Đăng ký thành công, chuyển hướng đến trang đăng nhập
                    // Thêm param success=1 để Login2.0.php biết và hiển thị thông báo
                    header("Location: /scm/views/CUSTOMER/index.php?page=login&success=1");
                    exit;
                } else {
                    // Đăng ký thất bại, $res là string lỗi từ model
                    if ($res === 'email_exists') {
                        $msg_error = 'Email này đã được sử dụng.';
                    } elseif ($res === 'register_failed') {
                        $msg_error = 'Đăng ký thất bại, vui lòng thử lại.';
                    } else {
                        $msg_error = $res; // Hiển thị lỗi máy chủ (nếu có)
                    }
                }
            }
        }

        // (GET request) hoặc (POST thất bại): Hiển thị lại form đăng ký
        include __DIR__ . '/../../views/CUSTOMER/Register2.0.php';
    }

    public function cart(){
        // Khởi tạo giỏ hàng nếu chưa có
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Xử lý các thao tác
    $message = '';
    $messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Xóa sản phẩm khỏi giỏ hàng
    if (isset($_POST['remove_item'])) {
        $productId = $_POST['product_id'];
        unset($_SESSION['cart'][$productId]);
        $message = 'Đã xóa sản phẩm khỏi giỏ hàng!';
        $messageType = 'info';
    }
    
    // Cập nhật trạng thái chọn mua
    if (isset($_POST['toggle_select'])) {
        $productId = $_POST['product_id'];
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['selected'] = !$_SESSION['cart'][$productId]['selected'];
        }
    }
    
    // Chọn tất cả sản phẩm
    if (isset($_POST['select_all'])) {
        foreach ($_SESSION['cart'] as $id => $item) {
            $_SESSION['cart'][$id]['selected'] = true;
        }
    }
    
    // Bỏ chọn tất cả sản phẩm
    if (isset($_POST['unselect_all'])) {
        foreach ($_SESSION['cart'] as $id => $item) {
            $_SESSION['cart'][$id]['selected'] = false;
        }
    }
    
    // Đặt mua
    if (isset($_POST['checkout'])) {
        $selectedItems = array_filter($_SESSION['cart'], function($item) {
            return isset($item['selected']) && $item['selected'];
        });
        
        if (empty($selectedItems)) {
            $message = 'Vui lòng chọn ít nhất một sản phẩm để đặt mua!';
            $messageType = 'warning';
        } else {
            // Tính tổng tiền các sản phẩm được chọn
            $total = 0;
            foreach ($selectedItems as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            // Xóa các sản phẩm đã mua khỏi giỏ hàng
            foreach ($selectedItems as $id => $item) {
                unset($_SESSION['cart'][$id]);
            }
            
            $message = 'Đặt mua thành công! Tổng tiền: ' . number_format($total, 0, ',', '.') . ' VNĐ';
            $messageType = 'success';
        }
    }
}

        // Tính tổng tiền của các sản phẩm được chọn
        $totalAmount = 0;
        $selectedCount = 0;
        foreach ($_SESSION['cart'] as $item) {
        if (isset($item['selected']) && $item['selected']) {
        $totalAmount += $item['price'] * $item['quantity'];
        $selectedCount++;
        }
    }
    include __DIR__ . '/../../views/CUSTOMER/feature/cart.php';
}



    // ==============================
    // 🧾 Tạo đơn mua hàng
    // ==============================
    public function createPurchase() {


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $admin_id = $_SESSION['admin_id'] ?? 1; // Lấy admin đang login
            $supplier_id = $_POST['supplier_id'];
            $brand = $_POST['brand'];
            $total = $_POST['total'];
            $items = $_POST['items'];

            $success = $this->model->addPurchase($admin_id, $supplier_id, $brand, $total, $items);
            if ($success) {
                header("Location: index.php?page=createPurchase&success=1");
                exit;
            } else {
                echo "<p style='color:red'>❌ Lỗi khi tạo đơn hàng!</p>";
            }
        }

        $suppliers = $this->model->getSuppliers();
        include __DIR__ . '/../../views/admin/feature/create_purchase.php';
    }

    // ==============================
    // 📜 Danh sách đơn hàng
    // ==============================
    public function viewPurchases() {


        $purchases = $this->model->getAllPurchases();
        include __DIR__ . '/../../views/admin/feature/purchase_list.php';
    }

    // ==============================
    // 📦 Quản lý sản phẩm
    // ==============================
    public function manageProducts() {



        $PUBLIC_URL = '/scm/public/'; 
        $ASSETS_URL = '/scm/public/';


        $message = ''; 
        $product_to_edit = null; 

        // --- Phân trang + lọc ---
        $products_per_page = 10;
        $filter_type_id = (int)($_GET['type_id'] ?? 0);
        $current_page = (int)($_GET['p'] ?? 1);

        if ($current_page < 1) $current_page = 1;
        $offset = ($current_page - 1) * $products_per_page;

        // --- Thông báo ---
        if (isset($_GET['msg'])) {
            $msgMap = [
                'delete_ok' => 'Xóa sản phẩm thành công!',
                'delete_err' => 'Lỗi khi xóa sản phẩm.',
                'save_ok'   => 'Lưu sản phẩm thành công!',
                'save_err'  => 'Lỗi khi lưu sản phẩm.'
            ];
            $message = $msgMap[$_GET['msg']] ?? '';
        }

        // --- POST: Thêm/Sửa ---
        if (isset($_POST['action'])) {
            $name = $_POST['product_name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = (float)($_POST['price'] ?? 0);
            $stock = (int)($_POST['stock'] ?? 0);
            $brand = $_POST['brand'] ?? '';
            $product_type_id = (int)($_POST['product_type_id'] ?? 0);
            
            $filter_param = (int)($_POST['type_id'] ?? 0);
            $page_param = (int)($_POST['p'] ?? 1);

            $success = false;

            if ($product_type_id === 0) {
                $message = 'Vui lòng chọn loại sản phẩm.';
            } else {
                if ($_POST['action'] === 'add_product' && !empty($name) && $price > 0) {
                    $success = $this->model->addProduct($name, $description, $price, $stock, $brand, $product_type_id);
                } elseif ($_POST['action'] === 'update_product' && !empty($_POST['product_id'])) {
                    $id = (int)$_POST['product_id'];
                    $success = $this->model->updateProduct($id, $name, $description, $price, $stock, $brand, $product_type_id);
                }
            }

            if (empty($message)) {
                
                $msg = $success ? 'save_ok' : 'save_err';
                if ($filter_param > 0) $params[] = "type_id=$filter_param";
                if ($page_param > 1) $params[] = "p=$page_param";
                header("Location: index.php?page=product&msg=$msg"
                .($filter_param > 0 ? "&type_id=$filter_param" : "") 
                .($page_param > 1 ? "&p=$page_param" : "")
            );
                exit;
            }
        }

        // --- GET: Xóa/Sửa ---
        if (isset($_GET['action'])) {
            $action = $_GET['action'];
            $id = (int)($_GET['id'] ?? 0);

            if ($action === 'delete' && $id > 0) {
                $success = $this->model->deleteProduct($id);
                $msg = $success ? 'delete_ok' : 'delete_err';
                header("Location: index.php?page=product&msg=$msg&type_id=$filter_type_id&p=$current_page");
                exit;
            }

            if ($action === 'edit' && $id > 0) {
                $product_to_edit = $this->model->getProductById($id);
            }
        }

        // --- Lấy dữ liệu cho view ---
        $product_types = $this->model->getProductTypes()->fetch_all(MYSQLI_ASSOC);
        $total_products = $this->model->countProducts($filter_type_id);
        $total_pages = ceil($total_products / $products_per_page);
        $products = $this->model->getProducts($filter_type_id, $products_per_page, $offset);

        include __DIR__ . '/../../views/CUSTOMER/feature/manage_products.php';
    }

    // ==============================
    // 📊 Dashboard
    // ==============================
    public function dashboard() {

        include __DIR__ . '/../../views/CUSTOMER/dashboard.php';
    }

    // ==============================
    // 🚪 Đăng xuất
    // ==============================
    public function logout() {
        // Hàm này sẽ tự động gọi session_start() bên trong nó
        $this->model->logoutCustomer(); 
        
        // Sau khi logout, chuyển về trang chủ
        header("Location: index.php?page=home");
        exit;
    }
}
?>
