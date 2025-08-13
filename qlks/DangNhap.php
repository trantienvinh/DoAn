<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng Nhập</title> <link rel="stylesheet" href="css/style.css">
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
    <a href="DangNhap.php" >Đăng Nhập</a>
    <a href="Admin.php" id="admin-link" style="display:none;">Admin</a>
  </nav>

  <div class="login-container">
    <h2>Đăng Nhập</h2>
    <form id="loginForm" autocomplete="off">

      <label for="username">Tên đăng nhập</label>
      <input type="text" id="username" placeholder="Nhập tên đăng nhập" required autocomplete="new-username">

      <label for="password">Mật khẩu</label>
      <input type="password" id="password" placeholder="Nhập mật khẩu" required autocomplete="new-password">

      <button type="submit">Đăng Nhập</button>
      <p>Chưa có tài khoản? <a href="DangKy.php">Đăng ký ngay</a></p>
    </form>
  </div>

  <footer>
    <p>&copy; 2025 Khách Sạn Sang Trọng</p>
  </footer>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
      loginForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;

        fetch('api/login.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ username: username, password: password }),
        })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              alert(data.message);
              window.location.href = 'index.php'; // Chuyển hướng sau khi đăng nhập thành công
            } else {
              alert(data.message);
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Đã có lỗi xảy ra trong quá trình đăng nhập.');
        });
      });
    }

    // --- Xử lý menu đăng nhập/admin (giống DangKy.php) ---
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