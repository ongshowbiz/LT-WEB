<?php
$ASSETS_URL = '/scm/public/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="<?= $ASSETS_URL ?>css/styles.css">
    <link rel="stylesheet" href="<?= $ASSETS_URL ?>css/submenu.css">
    
    <title>Liên Hệ</title>
</head>
<body>
    
    <?php
    // 1. Tải Header (Menu)
    include __DIR__ . '/../partial/header.php';
    ?>
    
    <div class="main-body-wrapper">
        
        <?php
        // 3. Include Sidebar (menu.php) ở cột trái
        include __DIR__ . '/../partial/menu.php';
        ?>

         <main>
        <div class="container" style="padding-top: 80px; padding-bottom: 80px; min-height: 60vh;">
            <h2>Nếu nhân viên có thắc gì thì vui lòng liên hệ cho quản lý: </h2>
            <p>
                Email: Jack97@QLCCU.com
            </p>
            <p>
                SĐT: 113
            </p>
        </div>
    </main>

    </div>


    <?php 
    // 3. Tải Footer
    include __DIR__ . '/../partial/footer.php'; 
    ?>

    <script src="/scm/public/js/carousel.js"> </script>

</body>
</html>