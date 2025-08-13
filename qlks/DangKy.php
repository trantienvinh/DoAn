<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng Ký</title> 
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header style="background-image: url('img/giaodien.jpg'); background-size: cover; background-position: center; color: white; padding: 5px 10px;">
  <h1 style="font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Lion Hotel</h1>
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

  <div class="login-container">
    <h2>Đăng Ký Tài Khoản</h2>
    <form id="registerForm" autocomplete="off" novalidate>
  <input type="text" style="display:none" name="fake_username" autocomplete="username">
  <input type="password" style="display:none" name="fake_password" autocomplete="new-password">

  <label for="name">Họ và Tên:</label>
  <input type="text" id="name" name="name" placeholder="Nhập họ và tên của bạn" required>

  <label for="email">Email:</label>
  <input type="email" id="email" name="email" placeholder="Nhập địa chỉ email" required>

  <label for="phone">Số điện thoại:</label>
  <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại (tùy chọn)">

  <label for="username">Tên đăng nhập:</label>
  <input type="text" id="username" name="username" placeholder="Chọn tên đăng nhập" required autocomplete="new-username">

  <label for="password">Mật khẩu:</label>
  <input type="password" id="password" name="password" placeholder="Tạo mật khẩu" required autocomplete="new-password">

  <label for="confirm-password">Xác nhận Mật khẩu:</label>
  <input type="password" id="confirm-password" placeholder="Xác nhận mật khẩu" required autocomplete="new-password">

      <button type="submit">Đăng Ký</button>
      <p>Bạn đã có tài khoản? <a href="DangNhap.php">Đăng nhập ngay</a></p>
    </form>
  </div>

  <footer>
    <p>&copy; 2025 Khách Sạn Sang Trọng</p>
  </footer>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
      registerForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm-password').value;

        if (password !== confirmPassword) {
          alert('Mật khẩu xác nhận không khớp.');
          return;
        }

        fetch('api/register.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            username: username,
            password: password, // NHẮC LẠI: Trong thực tế cần hash mật khẩu ở frontend hoặc backend
            name: name,
            email: email,
            phone: phone
          }),
        })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              alert(data.message);
              window.location.href = 'DangNhap.php'; // Chuyển hướng sau khi đăng ký thành công
            } else {
              alert(data.message);
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Đã có lỗi xảy ra trong quá trình đăng ký.');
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
</body>
</html>