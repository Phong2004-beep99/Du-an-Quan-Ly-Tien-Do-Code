<?php
session_start();
require_once __DIR__ . '/../../config/ket_noi.php';

$action = $_GET['action'] ?? '';

// Đăng nhập
if ($action === 'xu_ly_dang_nhap') {
    $ten = $_POST['ten_dang_nhap'] ?? '';
    $mat_khau = $_POST['mat_khau'] ?? '';

    if (empty($ten) || empty($mat_khau)) {
        header("Location: /quan_ly_tien_do_du_an/views/auth/dang_nhap.php?error=empty");
        exit;
    }

    $stmt = $conn->prepare("SELECT id, mat_khau_hash, ho_ten, la_quan_tri FROM nguoi_dung WHERE ten_dang_nhap = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $ten, $ten);
    $stmt->execute();
    $rs = $stmt->get_result();

    if ($rs->num_rows === 1) {
        $user = $rs->fetch_assoc();
        if (password_verify($mat_khau, $user['mat_khau_hash'])) {
            $_SESSION['nguoi_id'] = $user['id'];
            $_SESSION['ho_ten'] = $user['ho_ten'];
            $_SESSION['la_quan_tri'] = $user['la_quan_tri'];
            header("Location: /quan_ly_tien_do_du_an/public/index.php?page=trang_chu");
            exit;
        } else {
            header("Location: /quan_ly_tien_do_du_an/views/auth/dang_nhap.php?error=wrong_pass");
            exit;
        }
    } else {
        header("Location: /quan_ly_tien_do_du_an/views/auth/dang_nhap.php?error=not_found");
        exit;
    }
}

// Đăng xuất
elseif ($action === 'dang_xuat') {
    session_unset();
    session_destroy();
    header("Location: /quan_ly_tien_do_du_an/views/auth/dang_nhap.php");
    exit;
}

// Đăng ký
elseif ($action === 'dang_ky') {
    $ten = $_POST['ten_dang_nhap'] ?? '';
    $email = $_POST['email'] ?? '';
    $ho_ten = $_POST['ho_ten'] ?? '';
    $mat_khau = $_POST['mat_khau'] ?? '';

    if ($ten && $email && $mat_khau) {
        $check = $conn->prepare("SELECT id FROM nguoi_dung WHERE ten_dang_nhap = ? OR email = ?");
        $check->bind_param("ss", $ten, $email);
        $check->execute();
        $rs = $check->get_result();
        if ($rs->num_rows > 0) {
            header("Location: /quan_ly_tien_do_du_an/views/auth/dang_ky.php?error=exist");
            exit;
        }

        $hash = password_hash($mat_khau, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau_hash, email, ho_ten) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $ten, $hash, $email, $ho_ten);

        if ($stmt->execute()) {
            header("Location: /quan_ly_tien_do_du_an/views/auth/dang_ky.php?success=1");
            exit;
        } else {
            header("Location: /quan_ly_tien_do_du_an/views/auth/dang_ky.php?error=1");
            exit;
        }
    } else {
        header("Location: /quan_ly_tien_do_du_an/views/auth/dang_ky.php?error=empty");
        exit;
    }
}
?>
