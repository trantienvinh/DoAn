<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
        $role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';

        $sql = "SELECT b.id, b.user_id, u.username, r.name as room_name, r.type as room_type, b.customer_name, b.customer_email, b.customer_phone, b.checkin_date, b.checkout_date, b.payment_method, b.total_price, b.status, b.booked_at
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN rooms r ON b.room_id = r.id";

        if ($role !== 'admin' && $user_id > 0) {
            $sql .= " WHERE b.user_id = $user_id";
        } elseif ($role !== 'admin' && $user_id == 0) {
            // Nếu không phải admin và chưa đăng nhập, không trả về booking nào
            echo json_encode([]);
            $conn->close();
            exit();
        }

        $sql .= " ORDER BY b.booked_at DESC";

        $result = $conn->query($sql);

        $bookings = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $bookings[] = $row;
            }
        }
        echo json_encode($bookings);
        break;

    case 'POST': // Tạo đặt phòng mới
        // Đảm bảo người dùng đã đăng nhập để đặt phòng
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401); // Unauthorized
            echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập để đặt phòng.']);
            break;
        }

        $data = json_decode(file_get_contents("php://input"));

        if (isset($data->room_id) && isset($data->customer_name) && isset($data->checkin_date) && isset($data->checkout_date) && isset($data->payment_method) && isset($data->total_price)) {
            $user_id = (int)$_SESSION['user_id'];
            $room_id = (int)$data->room_id;
            $customer_name = $conn->real_escape_string($data->customer_name);
            $customer_email = isset($data->customer_email) ? $conn->real_escape_string($data->customer_email) : null;
            $customer_phone = isset($data->customer_phone) ? $conn->real_escape_string($data->customer_phone) : null;
            $checkin_date = $conn->real_escape_string($data->checkin_date);
            $checkout_date = $conn->real_escape_string($data->checkout_date);
            $payment_method = $conn->real_escape_string($data->payment_method);
            $total_price = (float)$data->total_price;
            $status = isset($data->status) ? $conn->real_escape_string($data->status) : 'Đã đặt'; // Mặc định là 'Đã đặt'

            // Kiểm tra tính hợp lệ của ngày tháng (ví dụ: ngày trả phòng sau ngày nhận phòng)
            if (strtotime($checkin_date) >= strtotime($checkout_date)) {
                echo json_encode(['success' => false, 'message' => 'Ngày trả phòng phải sau ngày nhận phòng.']);
                $conn->close();
                exit();
            }

            // Kiểm tra phòng trống (đơn giản, cần logic phức tạp hơn trong thực tế)
            // Logic này kiểm tra xem có bất kỳ booking nào khác cho cùng phòng
            // mà thời gian của booking đó chồng lấn với thời gian muốn đặt
            $availability_sql = "SELECT COUNT(*) AS booked_count FROM bookings
                                 WHERE room_id = $room_id
                                 AND ((checkin_date < '$checkout_date' AND checkout_date > '$checkin_date'))
                                 AND status != 'Đã hủy' AND status != 'Đã trả phòng'"; // Không tính các booking đã hủy hoặc đã trả phòng

            $availability_result = $conn->query($availability_sql);
            $booked_count = $availability_result->fetch_assoc()['booked_count'];

            if ($booked_count > 0) {
                 echo json_encode(['success' => false, 'message' => 'Phòng này đã có người đặt trong khoảng thời gian bạn chọn. Vui lòng chọn phòng khác hoặc khoảng thời gian khác.']);
                 $conn->close();
                 exit();
            }


            $sql = "INSERT INTO bookings (user_id, room_id, customer_name, customer_email, customer_phone, checkin_date, checkout_date, payment_method, total_price, status)
                    VALUES ($user_id, $room_id, '$customer_name', '$customer_email', '$customer_phone', '$checkin_date', '$checkout_date', '$payment_method', $total_price, '$status')";

            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Đặt phòng thành công!', 'booking_id' => $conn->insert_id]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi đặt phòng: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Vui lòng cung cấp đầy đủ thông tin đặt phòng.']);
        }
        break;

    case 'PUT': // Cập nhật trạng thái đặt phòng (chỉ admin)
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền cập nhật đặt phòng.']);
            break;
        }
        $data = json_decode(file_get_contents("php://input"));
        if (isset($data->id) && isset($data->status)) {
            $id = (int)$data->id;
            $status = $conn->real_escape_string($data->status);

            // Đảm bảo status là một trong các giá trị ENUM hợp lệ
            $valid_statuses = ['Đã đặt', 'Đã hủy', 'Đã nhận phòng', 'Đã trả phòng'];
            if (!in_array($status, $valid_statuses)) {
                echo json_encode(['success' => false, 'message' => 'Trạng thái không hợp lệ.']);
                break;
            }

            $sql = "UPDATE bookings SET status='$status' WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Cập nhật trạng thái đặt phòng thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi cập nhật trạng thái đặt phòng: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Thiếu ID hoặc trạng thái để cập nhật.']);
        }
        break;

    case 'DELETE': // Xóa đặt phòng (chỉ admin)
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Bạn không có quyền xóa đặt phòng.']);
            break;
        }
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $sql = "DELETE FROM bookings WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['success' => true, 'message' => 'Xóa đặt phòng thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa đặt phòng: ' . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Thiếu ID đặt phòng để xóa.']);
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