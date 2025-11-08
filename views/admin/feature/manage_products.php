<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="<?= $ASSETS_URL ?>css/styles.css">
    <link rel="stylesheet" href="<?= $ASSETS_URL ?>css/submenu.css">
    <link rel="stylesheet" href="<?= $ASSETS_URL ?>css/manage_products.css">
    <title>Quản Lý Sản Phẩm</title>
    
</head>
<body>
    
    <?php 
        
        include __DIR__ . '/../partial/header.php'; 
        
    ?>
    
    <main>
        <div class="admin-container">

    <?php 
        
        include __DIR__ . '/../partial/menu.php'; 
        
    ?>

            <div class="form-container">
                
                <h2><?php echo $product_to_edit ? 'Chỉnh Sửa Sản Phẩm' : 'Thêm Sản Phẩm Mới'; ?></h2>

                <form action="index.php?page=product" method="POST">
                    
                    <?php if ($product_to_edit): ?>
                        <input type="hidden" name="action" value="update_product">
                        <input type="hidden" name="product_id" value="<?php echo $product_to_edit['product_id']; ?>">
                    <?php else: ?>
                        <input type="hidden" name="action" value="add_product">
                    <?php endif; ?>
                    
                    <input type="hidden" name="type_id" value="<?php echo $filter_type_id; ?>">
                    <input type="hidden" name="p" value="<?php echo $current_page; ?>">


                    <div class="form-group">
                        <label for="product_name">Tên Sản Phẩm:</label>
                        <input type="text" id="product_name" name="product_name" 
                               value="<?php echo htmlspecialchars($product_to_edit['product_name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="brand">Thương Hiệu (Brand):</label>
                        <input type="text" id="brand" name="brand" 
                               value="<?php echo htmlspecialchars($product_to_edit['brand'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="product_type_id">Loại Sản Phẩm:</label>
                        <select id="product_type_id" name="product_type_id" required>
                            <option value="">-- Vui lòng chọn --</option>
                            <?php 
                            // $product_types là mảng được truyền từ controller
                            foreach ($product_types as $type): 
                                // Kiểm tra xem có đang sửa không, nếu có thì chọn đúng loại
                                $selected = '';
                                if ($product_to_edit && $product_to_edit['product_type_id'] == $type['product_type_id']) {
                                    $selected = 'selected';
                                }
                            ?>
                                <option value="<?php echo $type['product_type_id']; ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($type['type_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Mô Tả:</label>
                        <textarea id="description" name="description"><?php echo htmlspecialchars($product_to_edit['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="price">Giá:</label>
                        <input type="number" id="price" name="price" step="0.01" 
                               value="<?php echo $product_to_edit['price'] ?? ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Số Lượng Tồn Kho:</label>
                        <input type="number" id="stock" name="stock" 
                               value="<?php echo $product_to_edit['quantity'] ?? 0; ?>">
                    </div>


                    <button type="submit" class="btn btn-primary">
                        <?php echo $product_to_edit ? 'Cập Nhật' : 'Thêm Sản Phẩm'; ?>
                    </button>
                    
                    <?php if ($product_to_edit): ?>
                        <a href="index.php?page=product" class="btn btn-secondary">Hủy Sửa</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="list-container">
                <h2>Danh Sách Sản Phẩm</h2>
                
                <div class="filter-container">
                    <form action="index.php" method="GET">
                        <input type="hidden" name="page" value="product">
                        
                        <label for="filter_type_id">Lọc theo loại sản phẩm:</label>
                        <select name="type_id" id="filter_type_id">
                            <option value="0">-- Hiển thị tất cả --</option>
                             <?php 
                            // Dùng lại mảng $product_types
                            foreach ($product_types as $type): 
                                // Chọn đúng loại đang được lọc
                                $selected = ($filter_type_id == $type['product_type_id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $type['product_type_id']; ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($type['type_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-filter">Lọc</button>
                    </form>
                </div>


                <?php if (!empty($message)): ?>
                    <div class="message <?php echo strpos($message, 'Lỗi') !== false ? 'error' : 'success'; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <table class="product-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên Sản Phẩm</th>
                            <th>Thương Hiệu</th>
                            <th>Loại Sản Phẩm</th> <th>Giá</th>
                            <th>Tồn Kho</th>
                            <th>Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($products && $products->num_rows > 0): 
                            while($row = $products->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><?php echo $row['product_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['brand'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['type_name'] ?? 'N/A'); ?></td>
                                <td><?php echo number_format($row['price']); ?> VNĐ</td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td class="action-links">
                                    <a href="index.php?page=product&action=edit&id=<?php echo $row['product_id']; ?>&type_id=<?php echo $filter_type_id; ?>&p=<?php echo $current_page; ?>" class="edit">Sửa</a>
                                    <a href="index.php?page=product&action=delete&id=<?php echo $row['product_id']; ?>&type_id=<?php echo $filter_type_id; ?>&p=<?php echo $current_page; ?>" 
                                       class="delete" 
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">Xóa</a>
                                </td>
                            </tr>
                        <?php 
                            endwhile; 
                        else: 
                        ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">Chưa có sản phẩm nào (hoặc không tìm thấy kết quả lọc).</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <div class="pagination">
                    <?php 
                    // Chỉ hiển thị phân trang nếu có nhiều hơn 1 trang
                    if ($total_pages > 1):
                        // Link cho trang trước (Previous)
                        $prev_disabled = ($current_page <= 1) ? 'disabled' : '';
                        $prev_page = $current_page - 1;
                        $filter_param = ($filter_type_id > 0) ? "&type_id=$filter_type_id" : "";
                        
                        echo "<a href='index.php?page=product&p=$prev_page{$filter_param}' class='$prev_disabled'>&laquo; Trước</a>";

                        // Hiển thị các link số trang
                        for ($i = 1; $i <= $total_pages; $i++):
                            $active_class = ($i == $current_page) ? 'active' : '';
                    ?>
                        <a href="index.php?page=product&p=<?php echo $i; ?><?php echo $filter_param; ?>" class="<?php echo $active_class; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php 
                        endfor;
                        
                        // Link cho trang sau (Next)
                        $next_disabled = ($current_page >= $total_pages) ? 'disabled' : '';
                        $next_page = $current_page + 1;
                        echo "<a href='index.php?page=product&p=$next_page{$filter_param}' class='$next_disabled'>Sau &raquo;</a>";

                    endif; 
                    ?>
                </div>

            </div>
        </div>
    </main>
    <?php 
        // 5. Tải Footer
        // (Đi lùi 1 cấp từ .../ChucNang/ ra .../PHU/)
        include __DIR__ . '/../partial/footer.php'; 
    ?>
    
</body>
</html>