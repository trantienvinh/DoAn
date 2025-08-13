<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
  case 'GET':
    $roomId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($roomId > 0) {
      $sql = "SELECT id, name, type, price, capacity, stars, breakfast, image_url, description FROM rooms WHERE id = $roomId";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
        echo json_encode($result->fetch_assoc());
      } else {
        echo json_encode(['message' => 'Không tìm thấy phòng']);
      }
    } else {
      // Xử lý lọc theo giá và loại phòng
      $min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
      $max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : PHP_INT_MAX;
      $room_type = isset($_GET['room_type']) ? $conn->real_escape_string($_GET['room_type']) : '';

      $sql = "SELECT id, name, type, price, capacity, stars, breakfast, image_url, description 
              FROM rooms 
              WHERE price >= $min_price AND price <= $max_price";

      if (!empty($room_type)) {
        $sql .= " AND type = '$room_type'";
      }

      $result = $conn->query($sql);
      $rooms = [];
      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $rooms[] = $row;
        }
      }

      echo json_encode($rooms);
    }
    break;

    case 'POST': // Thêm phòng mới (chỉ admin)
        session_start(); // Kích hoạt session để kiểm tra vai trò
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền thêm phòng.']);
            break;
        }
        $data = json_decode(file_get_contents("php://input"));
        if (isset($data->name) && isset($data->type) && isset($data->price) && isset($data->capacity) && isset($data->stars) && isset($data->breakfast) && isset($data->image_url) && isset($data->description)) {
            $name = $conn->real_escape_string($data->name);
            $type = $conn->real_escape_string($data->type);
            $price = (float)$data->price;
            $capacity = (int)$data->capacity;
            $stars = (int)$data->stars;
            $breakfast = (int)$data->breakfast; // Boolean trong JS là true/false, MySQL nhận 1/0
            $image_url = $conn->real_escape_string($data->image_url);
            $description = $conn->real_escape_string($data->description);

            $sql = "INSERT INTO rooms (name, type, price, capacity, stars, breakfast, image_url, description) VALUES ('$name', '$type', $price, $capacity, $stars, $breakfast, '$image_url', '$description')";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Thêm phòng thành công!', 'id' => $conn->insert_id]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi thêm phòng: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Vui lòng cung cấp đầy đủ thông tin phòng.']);
        }
        break;

    case 'PUT': // Cập nhật phòng (chỉ admin)
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền cập nhật phòng.']);
            break;
        }
        $data = json_decode(file_get_contents("php://input"));
        if (isset($data->id) && isset($data->name) && isset($data->type) && isset($data->price) && isset($data->capacity) && isset($data->stars) && isset($data->breakfast) && isset($data->image_url) && isset($data->description)) {
            $id = (int)$data->id;
            $name = $conn->real_escape_string($data->name);
            $type = $conn->real_escape_string($data->type);
            $price = (float)$data->price;
            $capacity = (int)$data->capacity;
            $stars = (int)$data->stars;
            $breakfast = (int)$data->breakfast; // Boolean trong JS là true/false, MySQL nhận 1/0
            $image_url = $conn->real_escape_string($data->image_url);
            $description = $conn->real_escape_string($data->description);

            $sql = "UPDATE rooms SET name='$name', type='$type', price=$price, capacity=$capacity, stars=$stars, breakfast=$breakfast, image_url='$image_url', description='$description' WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Cập nhật phòng thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi cập nhật phòng: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Vui lòng cung cấp đầy đủ thông tin phòng để cập nhật.']);
        }
        break;

    case 'DELETE': // Xóa phòng (chỉ admin)
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền xóa phòng.']);
            break;
        }
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $sql = "DELETE FROM rooms WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Xóa phòng thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa phòng: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Thiếu ID phòng để xóa.']);
        }
        break;

    case 'OPTIONS':
        // Hỗ trợ CORS preflight request
        http_response_code(200);
        exit();
    default:
        echo json_encode(['success' => false, 'message' => 'Phương thức yêu cầu không được hỗ trợ.']);
        break;
}
?>
