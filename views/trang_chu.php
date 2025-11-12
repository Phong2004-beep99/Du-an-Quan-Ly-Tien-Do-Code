<?php include __DIR__.'/layout/dau_trang.php'; ?>
<div class="p-4 bg-light rounded">
  <h1>Dashboard</h1>
  <p>Chào mừng đến hệ thống quản lý tiến độ dự án.</p>
  <?php if (isset($_SESSION['ho_ten'])): ?>
  <p>Xin chào, <b><?= htmlspecialchars($_SESSION['ho_ten']) ?></b> 👋</p>
<?php endif; ?>

</div>
<?php include __DIR__.'/layout/cuoi_trang.php'; ?>