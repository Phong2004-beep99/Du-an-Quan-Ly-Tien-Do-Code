<?php include __DIR__.'/../layout/dau_trang.php'; ?>
<div class="d-flex justify-content-between">
  <h2>Danh sách công việc</h2>
  <a class="btn btn-success" href="/quan_ly_tien_do_du_an_full/public/index.php?page=cong_viec_them">+ Thêm công việc</a>
</div>
<?php
$rs = $conn->query('SELECT cv.*, da.ten_du_an FROM cong_viec cv LEFT JOIN du_an_quan_ly da ON cv.du_an_id = da.id ORDER BY cv.id DESC');
if($rs && $rs->num_rows>0):
?>
<table class="table mt-3">
  <thead><tr><th>ID</th><th>Tiêu đề</th><th>Dự án</th><th>Trạng thái</th><th>Tiến độ</th></tr></thead>
  <tbody>
    <?php while($r = $rs->fetch_assoc()): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['tieu_de']) ?></td>
        <td><?= htmlspecialchars($r['ten_du_an']) ?></td>
        <td><?= htmlspecialchars($r['trang_thai']) ?></td>
        <td><?= intval($r['tien_do']) ?>%</td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php else: ?>
  <p>Chưa có công việc.</p>
<?php endif; ?>
<?php include __DIR__.'/../layout/cuoi_trang.php'; ?>