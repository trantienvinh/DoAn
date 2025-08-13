<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Đặt Phòng - Khách Sạn Sang Trọng</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <header style="background-image: url('img/giaodien.jpg'); background-size: cover; background-position: center; color: white; padding: 5px 10px;">
  <h1 style="font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Đặt Phòng</h1>
  </header>
  <nav>
    <a href="index.php">Trang Chủ</a>
    <a href="Phong.php">Phòng</a>
    <a href="TienIch.php">Tiện Ích</a>
    <a href="DatPhong.php">Đặt Phòng</a>
    <a href="ThongTinDatPhong.php">Lịch Sử</a>
    <a href="LienHe.php">Liên Hệ</a>
    <a href="DangNhap.php" id="auth-link">Đăng Nhập</a>
    <a href="Admin.php" id="admin-link" style="display:none;">Admin</a>
  </nav>
   <script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('api/check_login_status.php')
            .then(response => response.json())
            .then(data => {
                if (!data.loggedin) {
                    alert('Bạn cần đăng nhập để đặt phòng');
                    window.location.href = 'DangNhap.php';
                }
            })
            .catch(error => {
                console.error('Error checking login status for booking:', error);
                alert('Không thể kiểm tra trạng thái đăng nhập. Vui lòng thử lại sau.');
                window.location.href = 'DangNhap.php';
            });

        // Lấy thông tin phòng đã chọn từ localStorage
        const selectedRoomId = localStorage.getItem('selectedRoomId');
        const selectedRoomName = localStorage.getItem('selectedRoomName');
        const selectedRoomPrice = localStorage.getItem('selectedRoomPrice');

        if (selectedRoomId && selectedRoomName && selectedRoomPrice) {
            document.getElementById('room-name-display').textContent = selectedRoomName;
            document.getElementById('room-price-display').textContent = parseFloat(selectedRoomPrice).toLocaleString('vi-VN') + ' VNĐ/đêm';
            document.getElementById('booking-room-id').value = selectedRoomId; // Lưu ID vào input hidden
            document.getElementById('booking-price-per-night').value = selectedRoomPrice; // Lưu giá vào input hidden
        } else {
            alert('Vui lòng chọn một phòng để đặt trước.');
            window.location.href = 'Phong.php'; // Chuyển hướng về trang danh sách phòng
        }

        // --- Xử lý form đặt phòng ---
        const bookingForm = document.getElementById('bookingForm');
        if (bookingForm) {
          bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const roomId = document.getElementById('booking-room-id').value;
            const customerName = document.getElementById('customer-name').value;
            const customerEmail = document.getElementById('customer-email').value;
            const customerPhone = document.getElementById('customer-phone').value;
            const checkinDate = document.getElementById('checkin-date').value;
            const checkoutDate = document.getElementById('checkout-date').value;
            const paymentMethod = document.getElementById('payment-method').value;
            const pricePerNight = parseFloat(document.getElementById('booking-price-per-night').value);

            // Tính toán tổng giá
            const date1 = new Date(checkinDate);
            const date2 = new Date(checkoutDate);
            const diffTime = Math.abs(date2 - date1);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays <= 0 || isNaN(diffDays)) {
                alert('Ngày trả phòng phải sau ngày nhận phòng và ít nhất là 1 đêm.');
                return;
            }

            const totalPrice = pricePerNight * diffDays;

            fetch('api/bookings.php', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
              },
              body: JSON.stringify({
                room_id: parseInt(roomId),
                customer_name: customerName,
                customer_email: customerEmail,
                customer_phone: customerPhone,
                checkin_date: checkinDate,
                checkout_date: checkoutDate,
                payment_method: paymentMethod,
                total_price: totalPrice,
                status: 'Đã đặt' // Trạng thái mặc định
              }),
            })
              .then(response => response.json())
              .then(data => {
                if (data.success) {
                  alert(data.message);
                  localStorage.removeItem('selectedRoomId');
                  localStorage.removeItem('selectedRoomName');
                  localStorage.removeItem('selectedRoomPrice');
                  window.location.href = 'ThongTinDatPhong.php'; // Chuyển hướng đến lịch sử đặt phòng
                } else {
                  alert(data.message);
                }
              })
              .catch(error => {
                console.error('Error:', error);
                alert('Đã có lỗi xảy ra trong quá trình đặt phòng.');
              });
          });
        }

      // --- Xử lý menu đăng nhập/admin (giống các file khác) ---
      const authLink = document.getElementById('auth-link');
      const adminLink = document.getElementById('admin-link');

      fetch('api/check_login_status.php')
          .then(response => response.json())
          .then(data => {
              if (data.loggedin) {
                  authLink.textContent = 'Đăng Xuất';
                  authLink.href = '#';
                  authLink.addEventListener('click', function (e) {
                      e.preventDefault();
                      fetch('api/logout.php', { method: 'POST' })
                          .then(res => res.json())
                          .then(logoutData => {
                              if (logoutData.success) {
                                  alert(logoutData.message);
                                  window.location.href = 'index.php';
                              }
                          });
                  });
                  if (data.role === 'admin') {
                      adminLink.style.display = 'block';
                  }
              } else {
                  authLink.textContent = 'Đăng Nhập';
                  authLink.href = 'DangNhap.php';
                  adminLink.style.display = 'none';
              }
          })
          .catch(error => console.error('Error checking login status:', error));

    });
  </script>

  <main class="booking-container">
    <h2>Thông tin đặt phòng</h2>
    <div class="room-info-display">
        <p>Phòng đã chọn: <strong id="room-name-display"></strong></p>
        <p>Giá mỗi đêm: <strong id="room-price-display"></strong></p>
    </div>
    <form id="bookingForm">
      <input type="hidden" id="booking-room-id" name="room_id">
      <input type="hidden" id="booking-price-per-night" name="price_per_night">

      <label for="customer-name">Họ và Tên Khách Hàng:</label>
      <input type="text" id="customer-name" name="customer_name" required>

      <label for="customer-email">Email:</label>
      <input type="email" id="customer-email" name="customer_email">

      <label for="customer-phone">Số Điện Thoại:</label>
      <input type="tel" id="customer-phone" name="customer_phone">

      <label for="checkin-date">Ngày Nhận Phòng:</label>
      <input type="date" id="checkin-date" name="checkin_date" required>

      <label for="checkout-date">Ngày Trả Phòng:</label>
      <input type="date" id="checkout-date" name="checkout_date" required>

      <label for="payment-method">Phương Thức Thanh Toán:</label>
      <select id="payment-method" name="payment_method" required>
        <option value="">Chọn phương thức</option>
        <option value="Chuyển khoản">Chuyển khoản</option>
        <option value="Tiền mặt">Tiền mặt</option>
        <option value="Thẻ tín dụng">Thẻ tín dụng</option>
      </select>

      <button type="submit">Xác Nhận Đặt Phòng</button>
    </form>
  </main>

  <footer>
    <p>&copy; 2025 Khách Sạn Sang Trọng</p>
  </footer>
</body>
</html>