<?php
// Chạy 1 lần để tạo user admin mặc định (admin / admin123)
require_once __DIR__ . '/../config/ket_noi.php';

$ten = 'admin';
$mat_khau = 'admin123';
$email = 'admin@example.com';
$ho_ten = 'Quản trị hệ thống';
$hash = password_hash($mat_khau, PASSWORD_DEFAULT);

$stmt = $conn->prepare('INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau_hash, email, ho_ten, la_quan_tri) VALUES (?, ?, ?, ?, 1)');
$stmt->bind_param('ssss', $ten, $hash, $email, $ho_ten);
if ($stmt->execute()) {
    echo "Tạo admin thành công. Tên đăng nhập: admin / Mật khẩu: admin123";
} else {
    echo 'Lỗi: ' . $conn->error;
}
?>