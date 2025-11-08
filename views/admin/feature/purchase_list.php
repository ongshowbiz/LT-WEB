<h2>Danh sách đơn hàng</h2>
<table border="1" cellpadding="6">
  <tr>
    <th>Mã đơn</th><th>Nhà cung cấp</th><th>Ngày</th><th>Tổng</th><th>Trạng thái</th>
  </tr>
  <?php while($p = $purchases->fetch_assoc()): ?>
  <tr>
    <td><?= $p['purchase_id'] ?></td>
    <td><?= htmlspecialchars($p['supplier_name']) ?></td>
    <td><?= $p['purchase_date'] ?></td>
    <td><?= $p['total'] ?></td>
    <td><?= $p['purchase_status'] ?></td>
  </tr>
  <?php endwhile; ?>
</table>
