<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Danh Sách Phòng</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <header style="background-image: url('img/giaodien.jpg'); background-size: cover; background-position: center; color: white; padding: 5px 10px;">
  <h1 style="font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Danh Sách Phòng</h1>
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

  <section class="filters">
    <input type="number" id="min-price" placeholder="Giá từ (VNĐ)" />
    <input type="number" id="max-price" placeholder="Giá đến (VNĐ)" />
    <select id="type-filter">
      <option value="">Loại phòng</option>
      <option value="Standard">Standard</option>
      <option value="Deluxe">Deluxe</option>
      <option value="Suite">Suite</option>
    </select>
    <button onclick="loadRooms()">Lọc Phòng</button>
  </section>

  <main>
    <h2>Các loại phòng của chúng tôi</h2>
    <div class="room-list" id="room-list"></div>
  </main>

  <footer>
    <p>&copy; 2025 Khách Sạn Sang Trọng</p>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      window.loadRooms = function () {
        const minPrice = parseFloat(document.getElementById('min-price').value) || 0;
        const maxPrice = parseFloat(document.getElementById('max-price').value) || 1000000000;
        const typeFilter = document.getElementById('type-filter').value;

        const params = new URLSearchParams();
        params.append('min_price', minPrice);
        params.append('max_price', maxPrice);
        if (typeFilter) params.append('room_type', typeFilter);

        fetch('api/rooms.php?' + params.toString())
          .then(response => response.json())
          .then(rooms => {
            renderRooms(rooms);
          })
          .catch(error => {
            console.error('Lỗi khi tải phòng:', error);
            document.getElementById('room-list').innerHTML = '<p>Không thể tải danh sách phòng.</p>';
          });
      };

      function renderRooms(rooms) {
        const roomList = document.getElementById('room-list');
        roomList.innerHTML = '';
        if (rooms.length === 0) {
          roomList.innerHTML = '<p>Không tìm thấy phòng nào phù hợp.</p>';
          return;
        }
        rooms.forEach(room => {
          const roomCard = document.createElement('div');
          roomCard.classList.add('room-card');
          roomCard.innerHTML = `
            <img src="${room.image_url}" alt="${room.name}">
            <h3>${room.name}</h3>
            <p>Loại: ${room.type}</p>
            <p>Giá: ${parseFloat(room.price).toLocaleString('vi-VN')} VNĐ/đêm</p>
            <p>Sức chứa: ${room.capacity} người</p>
            <p>Số sao: ${room.stars}</p>
            <p>Bữa sáng: ${room.breakfast ? 'Có' : 'Không'}</p>
            <p>${room.description}</p>
            <button onclick="viewRoomDetail(${room.id})">Xem chi tiết</button>
            <button onclick="bookRoom(${room.id}, '${room.name.replace(/'/g, "\\'")}', ${room.price})">Đặt ngay</button>
          `;
          roomList.appendChild(roomCard);
        });
      }

      window.bookRoom = function (id, name, price) {
        localStorage.setItem('selectedRoomId', id);
        localStorage.setItem('selectedRoomName', name);
        localStorage.setItem('selectedRoomPrice', price);
        window.location.href = 'DatPhong.php';
      }

      window.viewRoomDetail = function (roomId) {
        alert('Xem chi tiết phòng ID: ' + roomId);
      }

      loadRooms();

      // Xử lý trạng thái đăng nhập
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
        });
    });
  </script>
</body>
</html>
