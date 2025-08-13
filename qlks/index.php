<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Khách Sạn Sang Trọng</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <header style="background-image: url('img/giaodien.jpg'); background-size: cover; background-position: center; color: white; padding: 5px 10px;">
  <h1 style="font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Lion Hotel</h1>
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
  <section class="welcome-message" style="text-align: center; padding: 40px; background-color: #f0f8ff;">
     <b><h2>Chào mừng quý khách đến với Lion Hotel</h2></b>
    <p style="font-size: 1.2rem; max-width: 800px; margin: 20px auto; line-height: 1.6;">
        Trải nghiệm không gian nghỉ dưỡng đẳng cấp và dịch vụ tận tâm tại Khách Sạn Sang Trọng.  
        Chúng tôi luôn sẵn sàng mang đến cho quý khách kỳ nghỉ tuyệt vời và thoải mái nhất.  
        Hãy khám phá các loại phòng, tiện ích hiện đại và ưu đãi hấp dẫn ngay hôm nay!
    </p>
  </section>
    <section style="display: flex; align-items: flex-start; justify-content: center; padding: 40px; gap: 40px; background-color: #f9f9f9;">
  <!-- Hình ảnh khách sạn -->
  <div style="flex: 1; max-width: 500px;">
    <img src="img/gioithieu..jpg" alt="Khách sạn" style="width: 100%; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);" />
        <div style="margin-top: 20px; font-size: 16px; line-height: 1.6;">
        <b>
            <p>Địa chỉ: 123 Đường ABC, Quận XYZ, TP. Cần Thơ</p>
            <p>Điện thoại: (028) 1234 5678</p>
            <p>Email: <a href="mailto:lionhotel@gmail.com">lionhotel@gmail.com</a></p>
        </b>
        </div>
  </div>
  <!-- Thông tin giới thiệu -->
  <div style="flex: 1; max-width: 700px;">
    <h2>Giới thiệu về Lion Hotel !</h2>
    <p>Chào mừng quý khách đến với Khách sạn <b>Lion</b>, điểm đến lý tưởng cho những ai đang tìm kiếm sự thoải mái, tiện nghi và dịch vụ chuyên nghiệp trong lòng thành phố. Với vị trí đắc địa, gần trung tâm thương mại, khu vui chơi giải trí và các địa điểm tham quan nổi tiếng, khách sạn chúng tôi là lựa chọn hoàn hảo cho cả khách du lịch và người đi công tác.</p>
    <p><b>Lion Hotel</b> được thiết kế theo phong cách hiện đại xen lẫn nét thanh lịch, sang trọng, mang đến không gian lưu trú ấm cúng và thân thiện. Chúng tôi cung cấp nhiều loại phòng đa dạng như phòng tiêu chuẩn, phòng cao cấp và phòng suite – tất cả đều được trang bị đầy đủ tiện nghi: máy lạnh, TV màn hình phẳng, Wi-Fi tốc độ cao, minibar và phòng tắm riêng sạch sẽ. Mỗi phòng đều được chăm chút tỉ mỉ để đảm bảo sự hài lòng tối đa của quý khách.</p>
    <p>Không chỉ dừng lại ở dịch vụ lưu trú, khách sạn còn sở hữu nhà hàng sang trọng với thực đơn phong phú, phục vụ các món ăn Á – Âu được chế biến bởi đầu bếp giàu kinh nghiệm. Bên cạnh đó, chúng tôi còn có các tiện ích đi kèm như phòng họp, dịch vụ đưa đón sân bay, giặt ủi, và lễ tân phục vụ 24/7 để đáp ứng mọi nhu cầu của khách hàng.</p>
    <p>Với phương châm “Sự hài lòng của quý khách là thành công của chúng tôi”, toàn thể đội ngũ nhân viên tại khách sạn luôn nỗ lực mang đến những trải nghiệm tuyệt vời và đáng nhớ. Hãy đến với Khách sạn Lion để tận hưởng một kỳ nghỉ trọn vẹn, nơi bạn luôn được chào đón như trở về chính ngôi nhà của mình.</p>
  </div>
</section>
  <main style="text-align: center; margin-top: 40px;">
  <a href="Phong.php" style="display: inline-block; padding: 16px 32px; background-color: #007bff; color: white; font-size: 18px; font-weight: bold; border-radius: 8px; text-decoration: none; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: background-color 0.3s ease;">
    Xem Danh Sách Phòng
  </a>
</main>

  <footer>
    <p>&copy; 2025 Khách Sạn Sang Trọng</p>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function () {

      // --- Xử lý menu đăng nhập/admin ---
      const authLink = document.getElementById('auth-link');
      const adminLink = document.getElementById('admin-link');

      // Kiểm tra trạng thái đăng nhập từ API PHP
      fetch('api/check_login_status.php')
        .then(response => response.json())
        .then(data => {
          if (data.loggedin) {
            authLink.textContent = 'Đăng Xuất';
            authLink.href = '#'; // Tạm thời để '#' cho nút đăng xuất client-side
            authLink.addEventListener('click', function (e) {
              e.preventDefault();
              // Gửi yêu cầu đăng xuất đến API PHP
              fetch('api/logout.php', { method: 'POST' })
                .then(res => res.json())
                .then(logoutData => {
                  if (logoutData.success) {
                    alert(logoutData.message);
                    window.location.href = 'index.php'; // Chuyển về trang chủ sau khi đăng xuất
                  }
                })
                .catch(error => console.error('Error logging out:', error));
            });
            // Hiển thị liên kết Admin nếu là admin
            if (data.role === 'admin') {
              adminLink.style.display = 'block';
            } else {
              adminLink.style.display = 'none';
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