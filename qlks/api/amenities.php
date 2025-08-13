<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $sql = "SELECT id, name, icon, description FROM amenities";
        $result = $conn->query($sql);

        $amenities = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $amenities[] = $row;
            }
        }
        echo json_encode($amenities);
        break;

    case 'POST': // Thêm tiện ích mới (chỉ admin)
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thêm tiện ích.']);
            break;
        }
        $data = json_decode(file_get_contents("php://input"));
        if (isset($data->name) && isset($data->icon) && isset($data->description)) {
            $name = $conn->real_escape_string($data->name);
            $icon = $conn->real_escape_string($data->icon);
            $description = $conn->real_escape_string($data->description);

            $sql = "INSERT INTO amenities (name, icon, description) VALUES ('$name', '$icon', '$description')";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Thêm tiện ích thành công!', 'id' => $conn->insert_id]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi thêm tiện ích: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Vui lòng cung cấp đầy đủ thông tin tiện ích.']);
        }
        break;

    case 'PUT': // Cập nhật tiện ích (chỉ admin)
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền cập nhật tiện ích.']);
            break;
        }
        $data = json_decode(file_get_contents("php://input"));
        if (isset($data->id) && isset($data->name) && isset($data->icon) && isset($data->description)) {
            $id = (int)$data->id;
            $name = $conn->real_escape_string($data->name);
            $icon = $conn->real_escape_string($data->icon);
            $description = $conn->real_escape_string($data->description);

            $sql = "UPDATE amenities SET name='$name', icon='$icon', description='$description' WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Cập nhật tiện ích thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi cập nhật tiện ích: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Vui lòng cung cấp đầy đủ thông tin tiện ích để cập nhật.']);
        }
        break;

    case 'DELETE': // Xóa tiện ích (chỉ admin)
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền xóa tiện ích.']);
            break;
        }
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $sql = "DELETE FROM amenities WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Xóa tiện ích thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa tiện ích: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Thiếu ID tiện ích để xóa.']);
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