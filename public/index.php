<?php
// index.php - router nhẹ
session_start();
require_once __DIR__ . '/../config/ket_noi.php';

$page = $_GET['page'] ?? 'trang_chu';

// simple auth check for admin pages
function is_dang_nhap() {
    return !empty($_SESSION['nguoi_id']);
}
function la_admin() {
    return !empty($_SESSION['la_quan_tri']);
}

$map = [
    'trang_chu' => __DIR__ . '/../views/trang_chu.php',
    'dang_nhap' => __DIR__ . '/../views/auth/dang_nhap.php',
    'xu_ly_dang_nhap' => __DIR__ . '/../app/controllers/AuthController.php?action=xu_ly_dang_nhap',
    'dang_xuat' => __DIR__ . '/../app/controllers/AuthController.php?action=dang_xuat',
    'du_an_danh_sach' => __DIR__ . '/../views/du_an/danh_sach.php',
    'du_an_them' => __DIR__ . '/../views/du_an/them.php',
    'du_an_luu' => __DIR__ . '/../app/controllers/DuAnController.php?action=luu',
    'cong_viec_danh_sach' => __DIR__ . '/../views/cong_viec/danh_sach.php',
    'cong_viec_them' => __DIR__ . '/../views/cong_viec/them.php',
    'cong_viec_luu' => __DIR__ . '/../app/controllers/CongViecController.php?action=luu',
];

if(isset($map[$page])) {
    include $map[$page];
} else {
    echo 'Trang không tồn tại';
}
?>