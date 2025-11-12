<?php
/**
 * ket_noi.php
 * File cấu hình kết nối database dùng mysqli
 * - Đặt file này ngoài webroot nếu có thể (ở đây đặt trong config/)
 * - Sử dụng utf8mb4 để hỗ trợ tiếng Việt + emoji
 */

// Cấu hình (chỉnh theo môi trường của bạn)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';             // XAMPP mặc định là rỗng
$DB_NAME = 'quan_ly_tien_do_du_an';
$DB_PORT = 3306;          // thường là 3306

// Tùy chọn hiển thị lỗi (trong dev = true, khi deploy để false)
define('APP_DEBUG', true);

// Thiết lập timezone (tùy chỉnh nếu cần)
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Kết nối
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

// Kiểm tra kết nối
if ($conn->connect_errno) {
    // Nếu bật debug hiển thị chi tiết, ngược lại chỉ thông báo chung
    if (defined('APP_DEBUG') && APP_DEBUG) {
        die("Kết nối MySQL thất bại: (" . $conn->connect_errno . ") " . $conn->connect_error);
    } else {
        // Ghi log tuỳ ý ở đây (file log, syslog,...)
        die("Kết nối cơ sở dữ liệu thất bại. Vui lòng thử lại sau.");
    }
}

// Thiết lập charset/colation chuẩn
if (! $conn->set_charset('utf8mb4')) {
    // Nếu không đặt được charset, ghi log (nếu cần)
    if (defined('APP_DEBUG') && APP_DEBUG) {
        error_log("Không thể thiết lập charset utf8mb4: " . $conn->error);
    }
}

// Một vài helper nhỏ (tùy dùng)
// Hàm giúp chuẩn hoá dữ liệu đầu vào trước khi dùng trong câu lệnh không-prepared (không khuyến nghị)
function esc($value) {
    global $conn;
    return $conn->real_escape_string($value);
}

// Hàm đóng kết nối (cần gọi khi xong)
function dong_ket_noi() {
    global $conn;
    if ($conn) $conn->close();
}

// Bật hiển thị lỗi PHP (chỉ khi dev)
if (defined('APP_DEBUG') && APP_DEBUG) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
?>
