<?php
// Đảm bảo các biến này tồn tại nếu cần
$ASSETS_URL = $ASSETS_URL ?? '/scm/public/';
$PUBLIC_URL = $PUBLIC_URL ?? '/scm/views/admin/';
?>

<aside id="sidebar">
    <ul>
        <li><a href="<?= $PUBLIC_URL ?>?page=product"> Loại Sản phẩm</a></li>
        <li><a href="<?= $PUBLIC_URL ?>?page=Provide">Nhà cung cấp</a></li>
        <li><a href="<?= $PUBLIC_URL ?>?page=createPurchase">Đặt Hàng</a></li>
        <li><a href="<?= $PUBLIC_URL ?>?page=Warehoue">Kho</a></li>
        <li><a href="#">Kế hoạch cung ứng</a></li>
        <li><a href="#">Chỉnh sửa</a></li>
        <li><a href="<?= $PUBLIC_URL ?>?page=Delivery">Vận chuyển</a></li>
    </ul>

    <div class = "user-section">
        <img src="<?= $ASSETS_URL ?>img/admin.jpg" alt="User Icon" class="user-icon">
        <nav>
          <ul>
            <?php if (isset($_SESSION['admin_id'])): ?>
              <li><a href="<?= $PUBLIC_URL ?>?page=logout">Đăng xuất</a></li>
            <?php else: ?>
              <li><a href="<?= $PUBLIC_URL ?>?page=login">Đăng nhập</a></li>
            <?php endif; ?>
          </ul>
        </nav>
    </div>
    
    <div class="sidebar-contact">
        <h3>Contact Us</h3>
        <p>Email: Jack97@QLCCU.com </p>
    </div>
</aside>