-- Dữ liệu mẫu (chạy create_admin.php để tạo admin)
SET NAMES utf8mb4;
INSERT INTO du_an_quan_ly (ten_du_an, mo_ta, chu_so_huu, ngay_bat_dau, trang_thai, tien_do) VALUES
('Dự án mẫu', 'Dự án demo để kiểm tra hệ thống', NULL, CURDATE(), 'Đang thực hiện', 20);

INSERT INTO cong_viec (du_an_id, tieu_de, mo_ta, nguoi_phu_trach, trang_thai, tien_do) VALUES
(1, 'Thiết kế giao diện', 'Thiết kế giao diện chính', NULL, 'dang_thuc_hien', 30),
(1, 'Tạo API cơ bản', 'Tạo API cho dự án', NULL, 'todo', 0);
