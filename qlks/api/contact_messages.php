<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST': // Gửi tin nhắn mới
        $data = json_decode(file_get_contents("php://input"));
        if (isset($data->name) && isset($data->email) && isset($data->message)) {
            $name = $conn->real_escape_string($data->name);
            $email = $conn->real_escape_string($data->email);
            $message = $conn->real_escape_string($data->message);

            $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Tin nhắn của bạn đã được gửi thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi gửi tin nhắn: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin liên hệ.']);
        }
        break;
    case 'GET': // Lấy danh sách tin nhắn (chỉ admin)
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền xem tin nhắn.']);
            break;
        }
        $sql = "SELECT id, name, email, message, sent_at FROM contact_messages ORDER BY sent_at DESC";
        $result = $conn->query($sql);

        $messages = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $messages[] = $row;
            }
        }
        echo json_encode($messages);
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