<?php
$ASSETS_URL = $ASSETS_URL ?? '/scm/public/';
$PUBLIC_URL = $PUBLIC_URL ?? '/scm/views/admin/';
$isLogin = $isLogin ?? false; 
?>

<header>
  <?php if (! $isLogin): ?>
    <div class="logo-container">
      <img src="<?= $ASSETS_URL ?>img/logo1.jpg" alt="Logo" class="logo">
      <h1>Supply Chain Management For ADMIN</h1>
    </div>

    <nav>
      <ul>
        <li><a href="<?= $PUBLIC_URL ?>?page=home"> Trang Chủ</a></li>
        <li><a href="<?= $PUBLIC_URL ?>?page=contact">Liên Hệ</a></li>
      </ul>
    </nav>
  <?php else: ?>
    <!-- Header rút gọn khi đã login -->
  <?php endif; ?>
</header> 