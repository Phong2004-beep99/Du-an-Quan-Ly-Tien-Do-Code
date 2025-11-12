<?php
session_start();
require_once __DIR__ . '/../../config/ket_noi.php';
$action = $_GET['action'] ?? '';
if ($action === 'luu') {
    $du_an = intval($_POST['du_an_id']);
    $tieu_de = $_POST['tieu_de'] ?? '';
    $mo_ta = $_POST['mo_ta'] ?? '';
    $nguoi_phu_trach = intval($_POST['nguoi_phu_trach'] ?: 0) ?: null;
    $trang_thai = $_POST['trang_thai'] ?? 'todo';
    $tien_do = intval($_POST['tien_do'] ?? 0);

    $stmt = $conn->prepare('INSERT INTO cong_viec (du_an_id, tieu_de, mo_ta, nguoi_phu_trach, trang_thai, tien_do) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('issisi', $du_an, $tieu_de, $mo_ta, $nguoi_phu_trach, $trang_thai, $tien_do);
    if ($stmt->execute()) {
        header('Location: /quan_ly_tien_do_du_an_full/public/index.php?page=cong_viec_danh_sach');
        exit;
    } else {
        echo 'Lỗi: ' . $conn->error;
    }
}
?>