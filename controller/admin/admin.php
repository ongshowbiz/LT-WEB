<?php
require_once __DIR__ . '/../../connect/checkAdmin.php';
require_once __DIR__ . '/../../models/admin/admin.php';


class AdminController {
    private $model;

    public function __construct() {

        $this->model = new dbadmin();
    }

    // ==============================
    // 🏠 Trang chủ admin
    // ==============================
    public function home() {
        Session::checkAdmin();

        $PUBLIC_URL = '/scm/public/';
        $ASSETS_URL = '/scm/public/';


        include __DIR__ . '/../../views/admin/dashboard.php';
    }

    // ==============================
    // 📞 Trang liên hệ
    // ==============================
    public function contact() {
        Session::checkAdmin();


        $PUBLIC_URL = '/scm/public/';
        $ASSETS_URL = '/scm/public/';

        include __DIR__ . '/../../views/admin/pages/contact.php';
    }

    // ==============================
    // 🔐 Đăng nhập admin
    // ==============================
    public function login() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $msg = "";

        $PUBLIC_URL = '/scm/public/'; 
        $ASSETS_URL = '/scm/public/';


        if (!empty($_SESSION['admin_id'])) {
            header("Location: index.php?page=home");
            exit;
        }


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $admin_name = trim($_POST['admin_name']);
            $password = $_POST['password'];

            $res = $this->model->loginAdmin($admin_name, $password);

            if (is_array($res)) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $res['admin_id'];
                $_SESSION['admin_name'] = $res['admin_name'];
                $_SESSION['is_admin'] = true;

                header("Location: index.php?page=home");
                exit;
            } else {
                $msg = $res;
            }
        }

        include __DIR__ . '/../../views/admin/login.php';
    }

    // ==============================
    // 🧾 Tạo đơn mua hàng
    // ==============================
    public function createPurchase() {
        Session::checkAdmin();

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
        Session::checkAdmin();

        $purchases = $this->model->getAllPurchases();
        include __DIR__ . '/../../views/admin/feature/purchase_list.php';
    }

    // ==============================
    // 📦 Quản lý sản phẩm
    // ==============================
    public function manageProducts() {
        Session::checkAdmin();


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

        include __DIR__ . '/../../views/admin/feature/manage_products.php';
    }

    // ==============================
    // 📊 Dashboard
    // ==============================
    public function dashboard() {
        Session::checkAdmin();
        include __DIR__ . '/../../views/admin/dashboard.php';
    }

    // ==============================
    // 🚪 Đăng xuất
    // ==============================
    public function logout() {
        $this->model->logoutAdmin();
        header("Location: index.php?page=login");
        exit;
    }
}
?>
