<?php
$ASSETS_URL = '/scm/public/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="<?= $ASSETS_URL ?>STYLES/styles.css">
    <link rel="stylesheet" href="<?= $ASSETS_URL ?>STYLES/submenu.css">
    
    <title>Liên Hệ</title>
</head>
<body>
    
    <?php
    // 1. Tải Header (Menu)
    include __DIR__ . '/../partial/header.php';
    include __DIR__ . '/chuyenanh.php';
    ?>

    <h1> Chào mừng bạn đến với Cửa Hàng Quản Lý Chuỗi Cung Ứng</h1>
    <p> Hệ thống quản lý chuỗi cung ứng của chúng tôi được thiết kế để tối ưu hóa quy trình cung ứng từ nhà cung cấp đến khách hàng cuối cùng. Với giao diện thân thiện và các tính năng mạnh mẽ, 
    chúng tôi giúp doanh nghiệp của bạn quản lý tồn kho, đơn đặt hàng và vận chuyển một cách hiệu quả.</p>
    <p> Tại đây, bạn có thể tìm hiểu về các dịch vụ của chúng tôi, liên hệ với đội ngũ hỗ trợ khách hàng và khám phá cách chúng tôi có thể giúp doanh nghiệp của bạn phát triển mạnh mẽ trong thị trường cạnh tranh ngày nay.</p>
    <p> Hãy khám phá trang web của chúng tôi để biết thêm chi tiết và bắt đầu hành trình cải thiện chuỗi cung ứng của bạn ngay hôm nay!</p>
    <?php 
    // 3. Tải Footer
    include __DIR__ . '/../partial/footer.php'; 
    ?>

    <script src="/scm/public/js/carousel.js"> </script>

</body>
</html>
