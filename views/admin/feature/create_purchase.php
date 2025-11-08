<h2>Tạo đơn đặt hàng</h2>

<form method="POST" action="<?= $PUBLIC_URL ?>index.php?page=createPurchase">
  <label>Nhà cung cấp:</label>
  <select name="supplier_id" required>
    <?php while($s = $suppliers->fetch_assoc()): ?>
      <option value="<?= $s['supplier_id'] ?>"><?= htmlspecialchars($s['supplier_name']) ?></option>
    <?php endwhile; ?>
  </select><br><br>

  <label>Thương hiệu:</label>
  <input type="text" name="brand" required><br><br>

  <label>Sản phẩm:</label><br>
  <div>

    <select name="items[0][product_id]">
      <?php while($p = $products->fetch_assoc()): ?>
        <option value="<?= $p['product_id'] ?>"><?= htmlspecialchars($p['product_name']) ?></option>
      <?php endwhile; ?>
    </select>

    <input type="number" name="items[0][quantity]" min="1" placeholder="Số lượng" required>
    <input type="number" name="items[0][price]" step="0.01" placeholder="Giá" required>
  </div>

  <br>
  <label>Tổng tiền:</label>
  <input type="number" name="total" step="0.01" required><br><br>

  <button type="submit">Tạo đơn</button>
</form>
