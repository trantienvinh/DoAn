<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];

// Yêu cầu đăng nhập và là admin để truy cập API này
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403); // Forbidden
    echo json_encode(['success' => false, 'message' => 'Bạn không có quyền truy cập chức năng này.']);
    exit();
}

switch ($method) {
    case 'GET':
        $userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($userId > 0) {
            $sql = "SELECT id, username, name, email, phone, role, created_at FROM users WHERE id = $userId";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo json_encode($result->fetch_assoc());
            } else {
                echo json_encode(['message' => 'Người dùng không tìm thấy.']);
            }
        } else {
            $sql = "SELECT id, username, name, email, phone, role, created_at FROM users";
            $result = $conn->query($sql);

            $users = [];
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $users[] = $row;
                }
            }
            echo json_encode($users);
        }
        break;
    case 'PUT': // Cập nhật người dùng (chỉ cho phép admin chỉnh sửa vai trò, thông tin khác)
        $data = json_decode(file_get_contents("php://input"));
        if (isset($data->id) && isset($data->role) && isset($data->name) && isset($data->email) && isset($data->phone)) {
            $id = (int)$data->id;
            $name = $conn->real_escape_string($data->name);
            $email = $conn->real_escape_string($data->email);
            $phone = $conn->real_escape_string($data->phone);
            $role = $conn->real_escape_string($data->role);

            // Đảm bảo role là giá trị hợp lệ
            if (!in_array($role, ['user', 'admin'])) {
                echo json_encode(['success' => false, 'message' => 'Vai trò không hợp lệ.']);
                break;
            }

            $sql = "UPDATE users SET name='$name', email='$email', phone='$phone', role='$role' WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Cập nhật người dùng thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi cập nhật người dùng: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Thiếu thông tin người dùng để cập nhật.']);
        }
        break;
    case 'DELETE': // Xóa người dùng
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            // Ngăn không cho admin tự xóa chính mình (nếu cần)
            if ($id == $_SESSION['user_id']) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Bạn không thể xóa tài khoản của chính mình.']);
                break;
            }
            $sql = "DELETE FROM users WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Xóa người dùng thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa người dùng: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Thiếu ID người dùng để xóa.']);
        }
        break;
    case 'OPTIONS':
        http_response_code(200);
        exit();
    default:
        echo json_encode(['success' => false, 'message' => 'Phương thức yêu cầu không được hỗ trợ.']);
        break;
}

$conn->close();
?>