<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Liên Hệ - Khách Sạn Sang Trọng</title> <link rel="stylesheet" href="css/style.css">
 </head>

<body>
  <header style="background-image: url('img/giaodien.jpg'); background-size: cover; background-position: center; color: white; padding: 5px 10px;">
  <h1 style="font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Liên Hệ Khách Sạn</h1>
  </header>

  <nav>
    <a href="index.php">Trang Chủ</a>
    <a href="Phong.php">Phòng</a>
    <a href="TienIch.php">Tiện Ích</a>
    <a href="DatPhong.php">Đặt Phòng</a>
    <a href="ThongTinDatPhong.php">Lịch Sử</a>
    <a href="LienHe.php">Liên Hệ</a>
    <a href="DangNhap.php" id="auth-link">Đăng Nhập</a> <a href="Admin.php" id="admin-link" style="display:none;">Admin</a> </nav>
  </nav>

  <div class="container">
    <h1>Liên Hệ Với Chúng Tôi</h1>

    <form id="contactForm">
      <label for="name">Họ và Tên:</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>

      <label for="message">Tin nhắn:</label>
      <textarea id="message" name="message" rows="5" required></textarea>

      <button type="submit">Gửi Tin Nhắn</button>
    </form>

    <div class="contact-info">
      <h3>Thông tin liên hệ</h3>
      <p>Địa chỉ: 123 Đường ABC, Quận XYZ, TP. Cần Thơ</p>
      <p>Điện thoại: (028) 1234 5678</p>
      <p>Email: lionhotel@gmai.com</p>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Khách Sạn Sang Trọng</p>
  </footer>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    contactForm.addEventListener('submit', function(event) {
      event.preventDefault();

      const name = document.getElementById('name').value;
      const email = document.getElementById('email').value;
      const message = document.getElementById('message').value;

      fetch('api/contact_messages.php', { // Gọi API PHP
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ name: name, email: email, message: message }),
        })
        .then(response => response.json())
        .then(data => {
          alert(data.message);
          if (data.success) {
            contactForm.reset(); // Xóa nội dung trong form nếu gửi thành công
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Đã có lỗi xảy ra khi gửi tin nhắn. Vui lòng thử lại.');
        });
    });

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
</body>
</html>