<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tiện Ích - Khách Sạn Sang Trọng</title> <link rel="stylesheet" href="css/style.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" /> </head>

<body>
  <header style="background-image: url('img/giaodien.jpg'); background-size: cover; background-position: center; color: white; padding: 5px 10px;">
  <h1 style="font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Tiện Ích</h1>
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

  <main>
    <h1>Tiện Ích Nổi Bật</h1> <div class="amenities-grid" id="amenities-list">
      </div>
  </main>

  <footer>
    <p>&copy; 2025 Khách Sạn Sang Trọng</p>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      function loadAmenities() {
        fetch('api/amenities.php') // Gọi API PHP để lấy dữ liệu tiện ích
          .then(response => {
            if (!response.ok) {
              throw new Error('Network response was not ok ' + response.statusText);
            }
            return response.json();
          })
          .then(amenities => {
            const amenitiesList = document.getElementById('amenities-list');
            amenitiesList.innerHTML = ''; // Xóa các tiện ích hiện có

            if (amenities.length === 0) {
              amenitiesList.innerHTML = '<p>Không có tiện ích nào được tìm thấy.</p>';
              return;
            }

            amenities.forEach(amenity => {
              const amenityCard = document.createElement('div');
              amenityCard.classList.add('amenity-card');
              amenityCard.innerHTML = `
                <i class="material-icons">${amenity.icon}</i>
                <h3>${amenity.name}</h3>
                <p>${amenity.description}</p>
              `;
              amenitiesList.appendChild(amenityCard);
            });
          })
          .catch(error => {
            console.error('Error loading amenities:', error);
            document.getElementById('amenities-list').innerHTML = '<p>Không thể tải danh sách tiện ích. Vui lòng thử lại sau.</p>';
          });
      }

      loadAmenities(); // Tải tiện ích khi trang được load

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