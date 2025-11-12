<?php
// DuAnController minimal
session_start();
require_once __DIR__ . '/../../config/ket_noi.php';
$action = $_GET['action'] ?? '';
if ($action === 'luu') {
    $ten = $_POST['ten_du_an'] ?? '';
    $mo_ta = $_POST['mo_ta'] ?? '';
    $ngay_bd = $_POST['ngay_bat_dau'] ?: null;
    $ngay_kt = $_POST['ngay_ket_thuc'] ?: null;
    $trang_thai = $_POST['trang_thai'] ?? 'Mới';
    $tien_do = intval($_POST['tien_do'] ?? 0);
    $chu_so_huu = $_SESSION['nguoi_id'] ?? null;

    $stmt = $conn->prepare('INSERT INTO du_an_quan_ly (ten_du_an, mo_ta, chu_so_huu, ngay_bat_dau, ngay_ket_thuc, trang_thai, tien_do) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssisssi', $ten, $mo_ta, $chu_so_huu, $ngay_bd, $ngay_kt, $trang_thai, $tien_do);
    if ($stmt->execute()) {
        header('Location: /quan_ly_tien_do_du_an_full/public/index.php?page=du_an_danh_sach');
        exit;
    } else {
        echo 'Lỗi lưu: ' . $conn->error;
    }
}
?>