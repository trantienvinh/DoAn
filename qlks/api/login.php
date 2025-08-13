<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    if (isset($data->username) && isset($data->password)) {
        $username = $conn->real_escape_string($data->username);
        $password = $conn->real_escape_string($data->password);

        $sql = "SELECT id, username, password, role FROM users WHERE username = '$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            // Trong thực tế: password_verify($password, $user['password'])
            if ($password === $user['password']) { // So sánh mật khẩu (chưa hash, cần sửa trong thực tế)
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                echo json_encode(['success' => true, 'message' => 'Đăng nhập thành công!', 'role' => $user['role']]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Sai mật khẩu.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Tên đăng nhập không tồn tại.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Vui lòng cung cấp tên đăng nhập và mật khẩu.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Yêu cầu không hợp lệ.']);
}

$conn->close();
?>