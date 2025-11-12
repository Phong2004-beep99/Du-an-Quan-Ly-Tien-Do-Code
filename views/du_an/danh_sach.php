<?php include __DIR__.'/../layout/dau_trang.php'; ?>
<div class="d-flex justify-content-between align-items-center">
  <h2>Danh sách dự án</h2>
  <a class="btn btn-success" href="/quan_ly_tien_do_du_an_full/public/index.php?page=du_an_them">+ Thêm dự án</a>
</div>
<?php
$rs = $conn->query('SELECT * FROM du_an_quan_ly ORDER BY id DESC');
if($rs && $rs->num_rows>0):
?>
<table class="table mt-3">
  <thead><tr><th>ID</th><th>Tên</th><th>Trạng thái</th><th>Tiến độ</th></tr></thead>
  <tbody>
    <?php while($r = $rs->fetch_assoc()): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['ten_du_an']) ?></td>
        <td><?= htmlspecialchars($r['trang_thai']) ?></td>
        <td><?= intval($r['tien_do']) ?>%</td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php else: ?>
  <p>Chưa có dự án nào.</p>
<?php endif; ?>
<?php include __DIR__.'/../layout/cuoi_trang.php'; ?>