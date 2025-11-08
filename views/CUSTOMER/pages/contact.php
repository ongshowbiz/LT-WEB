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

            <h2>Nếu bạn có thắc gì thì vui lòng liên hệ</h2>
            <p>
                Email: (Email của bạn)
            </p>
            <p>
                SĐT: (Số điện thoại của bạn)
            </p>


    <?php 
    // 3. Tải Footer
    include __DIR__ . '/../partial/footer.php'; 
    ?>

    <script src="/scm/public/js/carousel.js"> </script>

</body>
</html>