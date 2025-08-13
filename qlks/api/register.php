<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Cho phép truy cập từ mọi nguồn (chỉ dùng cho phát triển)
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    if (isset($data->username) && isset($data->password) && isset($data->name) && isset($data->email)) {
        $username = $conn->real_escape_string($data->username);
        $password = $conn->real_escape_string($data->password); // Trong thực tế, hãy mã hóa mật khẩu!
        $name = $conn->real_escape_string($data->name);
        $email = $conn->real_escape_string($data->email);
        $phone = isset($data->phone) ? $conn->real_escape_string($data->phone) : null;

        // Kiểm tra xem username đã tồn tại chưa
        $check_sql = "SELECT id FROM users WHERE username = '$username'";
        $result = $conn->query($check_sql);

        if ($result->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Tên đăng nhập đã tồn tại.']);
        } else {
            // Mã hóa mật khẩu trước khi lưu (SỬ DỤNG PASSWORD_HASH TRONG THỰC TẾ)
            // $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $hashed_password = $password; // Tạm thời để plain text cho đơn giản, THAY THẾ BẰNG PASSWORD_HASH!

            $sql = "INSERT INTO users (username, password, name, email, phone) VALUES ('$username', '$hashed_password', '$name', '$email', '$phone')";

            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Đăng ký thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi đăng ký: ' . $conn->error]);
            }
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin bắt buộc.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Yêu cầu không hợp lệ.']);
}

$conn->close();
?>