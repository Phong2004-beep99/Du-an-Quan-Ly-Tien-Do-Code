<?php include __DIR__.'/../layout/dau_trang.php'; ?>
<h2>Thêm dự án</h2>
<form action="/quan_ly_tien_do_du_an_full/public/index.php?page=du_an_luu" method="post">
  <div class="mb-3">
    <label class="form-label">Tên dự án</label>
    <input name="ten_du_an" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Mô tả</label>
    <textarea name="mo_ta" class="form-control" rows="4"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Tiến độ (%)</label>
    <input type="number" name="tien_do" class="form-control" value="0" min="0" max="100">
  </div>
  <button class="btn btn-primary">Lưu</button>
</form>
<?php include __DIR__.'/../layout/cuoi_trang.php'; ?>