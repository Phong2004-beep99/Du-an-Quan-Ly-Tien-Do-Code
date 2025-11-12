<?php
// test_ket_noi.php
// Dùng để kiểm tra file ket_noi.php hoạt động bình thường

echo "<h2>🔍 Kiểm tra kết nối cơ sở dữ liệu</h2>";

require_once __DIR__ . '/config/ket_noi.php'; // gọi file kết nối

if ($conn->connect_errno) {
    echo "<p style='color:red;'>❌ Kết nối thất bại: (" . $conn->connect_errno . ") " . $conn->connect_error . "</p>";
    exit;
} else {
    echo "<p style='color:green;'>✅ Kết nối thành công tới cơ sở dữ liệu: <b>{$DB_NAME}</b></p>";
}

// Kiểm tra xem có bảng nào trong database không
$result = $conn->query("SHOW TABLES");
if ($result && $result->num_rows > 0) {
    echo "<h3>📋 Danh sách bảng trong cơ sở dữ liệu:</h3><ul>";
    while ($row = $result->fetch_array()) {
        echo "<li>" . htmlspecialchars($row[0]) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>⚠️ Chưa có bảng nào trong cơ sở dữ liệu (hãy import file <code>schema.sql</code>).</p>";
}

// Kiểm tra charset hiện tại
echo "<p>🔡 Charset hiện tại: <b>" . $conn->character_set_name() . "</b></p>";

// Đóng kết nối
$conn->close();
echo "<p>🔚 Kết nối đã được đóng.</p>";
?>
