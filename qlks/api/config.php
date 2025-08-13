<?php
// Bật hiển thị lỗi cho mục đích phát triển
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Mặc định của XAMPP, nếu bạn có mật khẩu thì thay đổi ở đây
define('DB_PASSWORD', '');     // Mặc định của XAMPP, nếu bạn có mật khẩu thì thay đổi ở đây
define('DB_NAME', 'qlks');  // Tên cơ sở dữ liệu bạn đã tạo (hoặc 'qlks' nếu bạn đổi tên)

// Kết nối đến cơ sở dữ liệu MySQL
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối cơ sở dữ liệu thất bại: " . $conn->connect_error);
}

// Đặt bộ ký tự cho kết nối
$conn->set_charset("utf8mb4");
?>