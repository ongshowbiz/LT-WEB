
<?php
$ASSETS_URL = '/scm/public/'; 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo $ASSETS_URL ?>STYLES/Giohang.CSS">
</head>
<body>
            <div class="content-area">
            <div class="cart-container">
                <h1 class="cart-title">
                    <i class="fas fa-shopping-cart"></i>
                    Giỏ hàng của bạn
                </h1>
                
                <?php if ($message): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <?php if ($messageType === 'success'): ?>
                            <i class="fas fa-check-circle"></i>
                        <?php elseif ($messageType === 'warning'): ?>
                            <i class="fas fa-exclamation-triangle"></i>
                        <?php else: ?>
                            <i class="fas fa-info-circle"></i>
                        <?php endif; ?>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($_SESSION['cart'])): ?>
                    <div class="message empty">
                        <div class="empty-icon">
                            <i class="fas fa-shopping-basket"></i>
                        </div>
                        <div>
                            <strong>Giỏ hàng của bạn đang trống!</strong><br>
                            <small>Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm.</small>
                        </div>
                        <div style="margin-top: 20px;">
                            <a href="products.php" class="btn btn-primary">
                                <i class="fas fa-shopping-bag"></i> Tiếp tục mua sắm
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    
                    <div class="cart-controls">
                        <div>
                            <form method="POST" style="display: inline;">
                                <button type="submit" name="select_all" class="btn btn-primary">
                                    <i class="fas fa-check-double"></i> Chọn tất cả
                                </button>
                            </form>
                            <form method="POST" style="display: inline;">
                                <button type="submit" name="unselect_all" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Bỏ chọn tất cả
                                </button>
                            </form>
                        </div>
                        <div class="selected-info">
                            Đã chọn: <strong><?php echo $selectedCount; ?></strong> / <?php echo count($_SESSION['cart']); ?> sản phẩm
                        </div>
                    </div>
                    
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th width="50">Chọn</th>
                                <th>Sản phẩm</th>
                                <th width="150">Đơn giá</th>
                                <th width="100">Số lượng</th>
                                <th width="150">Thành tiền</th>
                                <th width="100">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                                <tr>
                                    <td class="checkbox-cell">
                                        <form method="POST">
                                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                            <input type="checkbox" 
                                                   class="checkbox" 
                                                   <?php echo (isset($item['selected']) && $item['selected']) ? 'checked' : ''; ?>
                                                   onchange="this.form.submit()">
                                            <input type="hidden" name="toggle_select" value="1">
                                        </form>
                                    </td>
                                    <td>
                                        <div class="product-info">
                                            <?php if (isset($item['image'])): ?>
                                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="product-image">
                                            <?php endif; ?>
                                            <div class="product-name"><?php echo $item['name']; ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="price"><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</span>
                                    </td>
                                    <td class="quantity">
                                        <strong><?php echo $item['quantity']; ?></strong>
                                    </td>
                                    <td>
                                        <span class="price"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ</span>
                                    </td>
                                    <td>
                                        <form method="POST">
                                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                            <button type="submit" name="remove_item" class="btn btn-danger">
                                                <i class="fas fa-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div class="cart-summary">
                        <div class="total-info">
                            <div class="selected-info">Tổng tiền (<?php echo $selectedCount; ?> sản phẩm):</div>
                            <div class="total-amount"><?php echo number_format($totalAmount, 0, ',', '.'); ?> VNĐ</div>
                        </div>
                        <form method="POST">
                            <button type="submit" name="checkout" class="btn btn-success">
                                <i class="fas fa-shopping-bag"></i> Đặt mua
                            </button>
                        </form>
                    </div>
                    
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>