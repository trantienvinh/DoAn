<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Thông Tin Đặt Phòng</title> <link rel="stylesheet" href="css/style.css">
  <style>
    /* Thêm CSS cho trạng thái nếu chưa có trong style.css */
    .status-đã-đặt { color: #007bff; font-weight: bold; }
    .status-đã-hủy { color: #dc3545; font-weight: bold; }
    .status-đã-nhận-phòng { color: #28a745; font-weight: bold; }
    .status-đã-trả-phòng { color: #6f42c1; font-weight: bold; }
  </style>
</head>
<body>
  <header style="background-image: url('img/giaodien.jpg'); background-size: cover; background-position: center; color: white; padding: 5px 10px;">
  <h1 style="font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Lịch Sử Đạt Phòng</h1>
  </header>
  <nav> <a href="index.php">Trang Chủ</a>
    <a href="Phong.php">Phòng</a>
    <a href="TienIch.php">Tiện Ích</a>
    <a href="DatPhong.php">Đặt Phòng</a>
    <a href="ThongTinDatPhong.php">Lịch Sử</a>
    <a href="LienHe.php">Liên Hệ</a>
    <a href="DangNhap.php" id="auth-link">Đăng Nhập</a>
    <a href="Admin.php" id="admin-link" style="display:none;">Admin</a>
  </nav>

  <main>
    <h2>Thông tin đặt phòng của bạn</h2>
    <div id="booking-history"></div> </main>

  <footer>
    <p>&copy; 2025 Khách Sạn Sang Trọng</p> </footer>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    const bookingHistoryDiv = document.getElementById('booking-history');

    // Lấy thông tin người dùng và tải lịch sử đặt phòng
    let currentUserUsername = '';
    let currentUserRole = '';

    const authLink = document.getElementById('auth-link');
    const adminLink = document.getElementById('admin-link');

    fetch('api/check_login_status.php')
        .then(response => response.json())
        .then(data => {
            if (data.loggedin) {
                currentUserUsername = data.username;
                currentUserRole = data.role;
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
                } else {
                    adminLink.style.display = 'none';
                }
                // Sau khi có currentUserUsername và role, tải lịch sử đặt phòng
                fetch('api/bookings.php')
                    .then(res => res.json())
                    .then(bookings => renderBookings(bookings))
                    .catch(error => console.error('Error loading bookings for user:', error));

            } else {
                authLink.textContent = 'Đăng Nhập';
                authLink.href = 'DangNhap.php';
                adminLink.style.display = 'none';
                alert('Bạn cần đăng nhập để xem lịch sử đặt phòng.');
                window.location.href = 'DangNhap.php';
            }
        })
        .catch(error => {
            console.error('Error checking login status:', error);
            alert('Không thể kiểm tra trạng thái đăng nhập. Vui lòng thử lại sau.');
            window.location.href = 'DangNhap.php';
        });

    function renderBookings(bookings) {
      bookingHistoryDiv.innerHTML = ''; // Xóa nội dung cũ

      if (bookings.length === 0) {
        bookingHistoryDiv.innerHTML = '<p>Bạn chưa có lịch sử đặt phòng nào.</p>';
        return;
      }

      bookings.forEach(booking => {
          // Chỉ hiển thị đặt phòng của người dùng hiện tại nếu không phải admin
          // API bookings.php đã tự lọc theo user_id, nên đoạn này có thể không cần thiết
          // nhưng giữ lại để minh họa logic nếu API trả về tất cả
          if (currentUserRole !== 'admin' && booking.username !== currentUserUsername) {
              return; // Bỏ qua nếu không phải booking của user này
          }

          const bookingCard = document.createElement('div');
          bookingCard.classList.add('booking-card');
          bookingCard.innerHTML = `
              <h3>Đặt phòng #${booking.id} - ${booking.room_name} (${booking.room_type})</h3>
              <p><strong>Khách hàng:</strong> ${booking.customer_name}</p>
              <p><strong>Email:</strong> ${booking.customer_email || 'N/A'}</p>
              <p><strong>Điện thoại:</strong> ${booking.customer_phone || 'N/A'}</p>
              <p><strong>Ngày nhận phòng:</strong> ${new Date(booking.checkin_date).toLocaleDateString('vi-VN')}</p>
              <p><strong>Ngày trả phòng:</strong> ${new Date(booking.checkout_date).toLocaleDateString('vi-VN')}</p>
              <p><strong>Phương thức thanh toán:</strong> ${booking.payment_method}</p>
              <p><strong>Tổng giá:</strong> ${parseFloat(booking.total_price).toLocaleString('vi-VN')} ₫</p>
              <p><strong>Trạng thái:</strong> <span class="status-${booking.status.replace(/\s/g, '-').toLowerCase()}">${booking.status}</span></p>
              <p><strong>Thời gian đặt:</strong> ${new Date(booking.booked_at).toLocaleString('vi-VN')}</p>
          `;
          bookingHistoryDiv.appendChild(bookingCard);
      });
    }
  });
</script>
</body>
</html>