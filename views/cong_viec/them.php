<?php include __DIR__.'/../layout/dau_trang.php'; ?>
<h2>Thêm công việc</h2>
<form action="/quan_ly_tien_do_du_an_full/public/index.php?page=cong_viec_luu" method="post">
  <div class="mb-3">
    <label class="form-label">Dự án</label>
    <select name="du_an_id" class="form-select">
      <?php $r = $conn->query('SELECT id, ten_du_an FROM du_an_quan_ly ORDER BY ten_du_an'); while($d = $r->fetch_assoc()): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['ten_du_an']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Tiêu đề</label>
    <input name="tieu_de" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Mô tả</label>
    <textarea name="mo_ta" class="form-control" rows="3"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Tiến độ (%)</label>
    <input type="number" name="tien_do" class="form-control" value="0" min="0" max="100">
  </div>
  <button class="btn btn-primary">Lưu</button>
</form>
<?php include __DIR__.'/../layout/cuoi_trang.php'; ?>