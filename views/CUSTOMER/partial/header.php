<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// 1. Tải file header.php từ thư mục PHU
$BASE = '/scm/public/'; // chỉnh theo URL của bạn
?>
<header>
  <div class="logo-container">
    <button id = "menu" class="menu">☰ Menu</button>
    <img src="<?= $BASE ?>img/logo.png" alt="Logo" class="logo">
      <h1>Online grocery</h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.php?page=home"> Trang Chủ</a></li>
                <li><a href="index.php?page=about">Giới thiệu</a></li>
                <li><a href="index.php?page=contact">Liên Hệ</a></li>
                <li><a href="index.php?page=cart"> <i class="fa fa-shopping-cart"></i> 🛒</a></li>
            </ul>
        </nav>
</header>
  <aside id="sidebar">
    <button id="closeBtn">×</button>
      <!-- Menu items with dropdowns -->

<ul>
<li class="dropdown">
    <a href="#product"> Sản phẩm </a>

   <div class="submenu-box megamenu">
        <div class="megamenu-column">
            <ul class="submenu">
                <li class="dropdown">
                    <a href="#food">Thực phẩm </a>  
                      <div class="submenu-box">
                        <ul class="submenu">
                            <li><a href="#fresh-food">Thực phẩm tươi sống</a></li>
                            <li><a href="#frozen-food">Thực phẩm đông lạnh</a></li>
                            <li><a href="#prepared-foods">Thực phẩm chế biến</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
            <ul class="submenu">
                <li class="dropdown">
                    <a href="#household-goods">Đồ gia dụng </a>  
                      <div class="submenu-box">
                        <ul class="submenu">
                            <li><a href="#kitchen">Dụng cụ bếp</a></li>
                            <li><a href="#living-room">Phòng khách</a></li>
                            <li><a href="#bathroom">Phòng tắm</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
            <ul class="submenu">
                <li class="dropdown">
                    <a href="#electionics">Điện tử </a> 
                      <div class="submenu-box">
                        <ul class="submenu">
                            <li><a href="#computer">Máy tính</a></li>
                            <li><a href="#smartphone">Điện thoại</a></li>
                            <li><a href="#component">Linh kiện</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
                <ul class="submenu">
                    <li class="dropdown">  
                        <a href="#cosmetics">Mỹ phẩm</a>
                            <div class="submenu-box">
                             <ul class="submenu">
                                <li><a href="#body-care">Chăm sóc body</a></li>
                                <li><a href="#skin-care">Chăm sóc da mặt</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            <ul class="submenu">
                <li class="dropdown">
                    <a href="#fashion">Thời trang </a>
                      <div class="submenu-box">
                        <ul class="submenu">
                            <li><a href="#clother-male">Quần áo cho nam</a></li>
                            <li><a href="#clother-female">Quần áo cho nữ</a></li>
                            <li><a href="#clother-kid">Quần áo trẻ em</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
            </div>
        <!-- Vùng hiển thị ảnh minh họa -->
        <div class="megamenu-promo">
            <div class="promo-illustration">
            <img src="/scm/public/img/MUA.jpg" alt="mua" class="promo-image" id="promo-image">
    </div>
    <a href="#shop-now" class="promo-button" id="promo-link">MUA SẮM NGAY</a>
</div>

<li class="dropdown">
    <a href="#Provide">Nhà cung cấp</a>
      <div class="submenu-box megamenu">

        <div class="megamenu-column">
            <ul class="submenu">

                <li><a href="#local-suppliers">Nhà cung cấp trong nước</a></li>
                <li><a href="#international-suppliers">Nhà cung cấp quốc tế</a></li>
            
            </ul>
        </div>

          <div class="megamenu-promo">
            <img src="<?= $BASE ?>img/Đtăng.webp" alt="Logo sản phẩm" style="width: 150px; height: 150px; border-radius: 8px;">
            <a href="#shop-now" class="promo-button">XEM NHÀ CUNG CẤP</a>
        </div>

      </div>
</li>

    <li class="dropdown">
        <a href="#Order">Đặt Hàng</a>

        <div class="submenu-box">
            <ul class="submenu">
                <li><a href="#new-orders">Đơn hàng</a></li>
                <li><a href="#order-history">Lịch sử đơn hàng</a></li>
            </ul>
        </div>
        </li>

    <li class="dropdown">
        <a href="#Warehoue">Kho</a>

        <div class="submenu-box">
            <ul class="submenu">
                <li><a href="#inventory-management">Quản lý tồn kho</a></li>
                <li><a href="#stock-levels">Mức tồn kho</a></li>
            </ul>
        </div>
    </li>
</ul>

    <div class = "user-section">
        <img src="<?= $BASE ?>img/customer.png" alt="User Icon" class="user-icon">
        <div>
            <?php if (isset($_SESSION['customer_name']) && !empty($_SESSION['customer_name'])): ?>
            
                <span style="color: black; margin-right: 10px;">
                    👋Xin Chào <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
                </span>
                <a href="index.php?page=logout" id="btn-logout">Logout</a>

            <?php else: ?>

                <a href="index.php?page=login" id="btn-login">Login</a> 
                <a href="index.php?page=register" id="btn-register">Register</a>

            <?php endif; ?>
    </div>
    </div>
    <div class="sidebar-contact">
        <h3>Contact Us</h3>
        <p>Email: Jack97@QLCCU.com </p>
    </div>
  </aside>
    <!-- OVERLAY MỜ -->
  <div id="overlay"></div>
  <script src="<?= $ASSETS_URL ?>js/header.js"></script>
