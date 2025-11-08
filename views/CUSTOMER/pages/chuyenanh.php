<?php
$ASSETS_URL = '/scm/public/';
?>

<div class="carousel-container">
    <div class="carousel-slider">    
        <div class="carousel-slide">
            <img src="<?= $ASSETS_URL ?>img/bh.jpg" alt="Ảnh 1">
        </div>

        <div class="carousel-slide">
            <img src="<?= $ASSETS_URL ?>img/bh1.png" alt="Ảnh 2">
        </div>

        <div class="carousel-slide">
            <img src="<?= $ASSETS_URL ?>img/bh2.png" alt="Ảnh 3">
        </div>

        <div class="carousel-slide">
            <img src="<?= $ASSETS_URL ?>img/TNK1.png" alt="Ảnh 4">
        </div>
    </div>

    <button class="carousel-btn btn-prev">❮</button>
    <button class="carousel-btn btn-next">❯</button>

    <div class="carousel-dots"></div>
    <script src="<?= $ASSETS_URL ?>js/chuyenanh.js"></script>

</div>