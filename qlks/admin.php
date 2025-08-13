<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Trang Quản Trị - Khách Sạn Sang Trọng</title>
  <link rel="stylesheet" href="css/style.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
</head>
<body>
  <header style="background-image: url('img/giaodien.jpg'); background-size: cover; background-position: center; color: white; padding: 5px 10px;">
  <h1 style="font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Quản Trị Khách Sạn</h1>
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

  <main class="admin-container">
    <h2>Quản Lý Người Dùng</h2>
    <div class="admin-section">
      <table id="user-table">
        <thead>
          <tr>
            <th>Tên</th>
            <th>Email</th>
            <th>Điện thoại</th>
            <th>Tên đăng nhập</th>
            <th>Vai trò</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          </tbody>
      </table>
    </div>

    <h2>Quản Lý Phòng</h2>
    <div class="admin-section">
      <h3>Thêm Phòng Mới</h3>
      <form id="addRoomForm">
        <label for="room-name">Tên Phòng:</label>
        <input type="text" id="room-name" name="name" required>

        <label for="room-type">Loại Phòng:</label>
        <input type="text" id="room-type" name="type" required>

        <label for="room-price">Giá (VNĐ):</label>
        <input type="number" id="room-price" name="price" required min="0">

        <label for="room-capacity">Sức Chứa:</label>
        <input type="number" id="room-capacity" name="capacity" required min="1">

        <label for="room-stars">Số Sao:</label>
        <input type="number" id="room-stars" name="stars" required min="1" max="5">

        <input type="checkbox" id="room-breakfast" name="breakfast">
        <label for="room-breakfast">Bao gồm bữa sáng</label>

        <label for="room-image">URL Hình Ảnh:</label>
        <input type="text" id="room-image" name="image_url" placeholder="images/room_default.jpg">

        <label for="room-description">Mô Tả:</label>
        <textarea id="room-description" name="description" rows="4"></textarea>

        <button type="submit">Thêm Phòng</button>
      </form>

      <h3>Danh Sách Phòng</h3>
      <table id="room-admin-table">
        <thead>
          <tr>
            <th>Ảnh</th>
            <th>Tên</th>
            <th>Loại</th>
            <th>Giá</th>
            <th>Sức chứa</th>
            <th>Sao</th>
            <th>Bữa sáng</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          </tbody>
      </table>
    </div>

    <h2>Quản Lý Đặt Phòng</h2>
    <div class="admin-section">
      <table id="booking-table">
        <thead>
          <tr>
            <th>ID Đặt phòng</th>
            <th>Khách hàng</th>
            <th>Phòng</th>
            <th>Ngày nhận phòng</th>
            <th>Ngày trả phòng</th>
            <th>Tổng giá</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          </tbody>
      </table>
    </div>

    <h2>Thống Kê Doanh Thu</h2>
    <div class="admin-section">
      <p>Doanh thu tổng: <strong id="unfiltered-revenue">0 ₫</strong></p>
      <div class="revenue-filter">
        <label for="start-date">Từ ngày:</label>
        <input type="date" id="start-date">
        <label for="end-date">Đến ngày:</label>
        <input type="date" id="end-date">
        <button onclick="filterRevenue()">Lọc</button>
        <button onclick="resetRevenue()">Đặt lại</button>
      </div>
      <p>Doanh thu lọc: <strong id="filtered-revenue">0 ₫</strong></p>
    </div>

    <h2>Tin Nhắn Liên Hệ</h2>
    <div class="admin-section">
        <table id="contact-messages-table">
            <thead>
                <tr>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Tin nhắn</th>
                    <th>Thời gian gửi</th>
                </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
    </div>

  </main>

  <footer>
    <p>&copy; 2025 Khách Sạn Sang Trọng</p>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // --- Xử lý menu đăng nhập/admin ---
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
              // Tải dữ liệu admin khi đăng nhập là admin
              loadUsers();
              loadAdminRooms();
              loadBookings();
              loadContactMessages();
            } else {
              alert('Bạn không có quyền truy cập trang quản trị.');
              window.location.href = 'index.php';
            }
          } else {
            alert('Bạn cần đăng nhập để truy cập trang quản trị.');
            window.location.href = 'DangNhap.php';
          }
        })
        .catch(error => {
            console.error('Error checking login status:', error);
            alert('Không thể kiểm tra trạng thái đăng nhập. Vui lòng thử lại sau.');
            window.location.href = 'DangNhap.php';
        });

      // === Quản Lý Người Dùng ===
      function loadUsers() {
        fetch('api/users.php') // Gọi API PHP
          .then(response => {
              if (!response.ok) {
                  return response.json().then(err => { throw new Error(err.message || 'Lỗi tải người dùng'); });
              }
              return response.json();
          })
          .then(users => {
            const userTableBody = document.querySelector('#user-table tbody');
            userTableBody.innerHTML = '';
            users.forEach(user => {
              const row = userTableBody.insertRow();
              row.innerHTML = `
                <td>${user.name}</td>
                <td>${user.email}</td>
                <td>${user.phone || 'N/A'}</td>
                <td>${user.username}</td>
                <td><span id="role-${user.id}">${user.role}</span></td>
                <td>${new Date(user.created_at).toLocaleDateString('vi-VN')}</td>
                <td>
                  <button onclick="editUser(${user.id})" class="btn-edit">Sửa</button>
                  <button onclick="deleteUser(${user.id})" class="btn-delete">Xóa</button>
                </td>
              `;
            });
          })
          .catch(error => {
            console.error('Error loading users:', error);
            alert('Lỗi tải danh sách người dùng: ' + error.message);
          });
      }

      window.editUser = function(id) { // Đặt hàm vào window scope
          fetch(`api/users.php?id=${id}`)
              .then(res => {
                  if (!res.ok) {
                      return res.json().then(err => { throw new Error(err.message || 'Lỗi lấy thông tin người dùng'); });
                  }
                  return res.json();
              })
              .then(user => {
                  const newName = prompt('Nhập tên mới:', user.name);
                  const newEmail = prompt('Nhập email mới:', user.email);
                  const newPhone = prompt('Nhập số điện thoại mới:', user.phone);
                  const newRole = prompt('Nhập vai trò mới (user/admin):', user.role);

                  if (newName !== null && newEmail !== null && newPhone !== null && newRole !== null) {
                      fetch('api/users.php', {
                          method: 'PUT',
                          headers: { 'Content-Type': 'application/json' },
                          body: JSON.stringify({
                              id: id,
                              name: newName,
                              email: newEmail,
                              phone: newPhone,
                              role: newRole
                          })
                      })
                      .then(response => response.json())
                      .then(data => {
                          alert(data.message);
                          if (data.success) {
                              loadUsers(); // Tải lại danh sách
                          }
                      })
                      .catch(error => console.error('Error updating user:', error));
                  }
              })
              .catch(error => console.error('Error fetching user for edit:', error));
      };

      window.deleteUser = function(id) { // Đặt hàm vào window scope
        if (confirm('Bạn có chắc chắn muốn xóa người dùng này?')) {
          fetch(`api/users.php?id=${id}`, {
            method: 'DELETE',
          })
            .then(response => response.json())
            .then(data => {
              alert(data.message);
              if (data.success) {
                loadUsers(); // Tải lại danh sách
              }
            })
            .catch(error => console.error('Error deleting user:', error));
        }
      };

      // === Quản Lý Phòng ===
      function loadAdminRooms() { // Đổi tên để tránh trùng với loadRooms ở index.php
        fetch('api/rooms.php')
          .then(response => response.json())
          .then(rooms => {
            const roomTableBody = document.querySelector('#room-admin-table tbody');
            roomTableBody.innerHTML = '';
            rooms.forEach(room => {
              const row = roomTableBody.insertRow();
              row.innerHTML = `
                <td><img src="${room.image_url}" alt="${room.name}" style="width: 50px; height: 50px; object-fit: cover;"></td>
                <td>${room.name}</td>
                <td>${room.type}</td>
                <td>${room.price.toLocaleString('vi-VN')} ₫</td>
                <td>${room.capacity}</td>
                <td>${room.stars}</td>
                <td>${room.breakfast ? 'Có' : 'Không'}</td>
                <td>
                  <button onclick="editAdminRoom(${room.id})" class="btn-edit">Sửa</button>
                  <button onclick="deleteAdminRoom(${room.id})" class="btn-delete">Xóa</button>
                </td>
              `;
            });
          })
          .catch(error => console.error('Error loading admin rooms:', error));
      }

      // Xử lý thêm phòng (Form có id="addRoomForm")
      const addRoomForm = document.getElementById('addRoomForm');
      if (addRoomForm) {
          addRoomForm.addEventListener('submit', function(e) {
              e.preventDefault();
              const formData = new FormData(this); // Lấy dữ liệu từ form

              // Chuyển FormData sang JSON
              const data = {};
              formData.forEach((value, key) => {
                  if (key === 'price' || key === 'capacity' || key === 'stars') {
                      data[key] = parseFloat(value); // Convert to number
                  } else if (key === 'breakfast') {
                      data[key] = this.elements[key].checked; // Lấy giá trị checked của checkbox
                  } else {
                      data[key] = value;
                  }
              });

              fetch('api/rooms.php', {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/json' },
                  body: JSON.stringify(data)
              })
              .then(response => response.json())
              .then(result => {
                  alert(result.message);
                  if (result.success) {
                      addRoomForm.reset();
                      loadAdminRooms(); // Tải lại danh sách phòng
                  }
              })
              .catch(error => console.error('Error adding room:', error));
          });
      }

      window.editAdminRoom = function(id) { // Đặt hàm vào window scope
          fetch(`api/rooms.php?id=${id}`) // Lấy thông tin phòng cụ thể để chỉnh sửa
              .then(res => res.json())
              .then(roomData => {
                  const newName = prompt('Tên phòng:', roomData.name);
                  const newType = prompt('Loại phòng:', roomData.type);
                  const newPrice = prompt('Giá:', roomData.price);
                  const newCapacity = prompt('Sức chứa:', roomData.capacity);
                  const newStars = prompt('Số sao:', roomData.stars);
                  const newBreakfast = confirm('Có bữa sáng không? (OK=Có, Cancel=Không)'); // Sử dụng confirm cho boolean
                  const newImageUrl = prompt('URL hình ảnh:', roomData.image_url);
                  const newDescription = prompt('Mô tả:', roomData.description);

                  if (newName !== null && newType !== null && newPrice !== null && newCapacity !== null && newStars !== null && newImageUrl !== null && newDescription !== null) {
                      fetch('api/rooms.php', {
                          method: 'PUT',
                          headers: { 'Content-Type': 'application/json' },
                          body: JSON.stringify({
                              id: id,
                              name: newName,
                              type: newType,
                              price: parseFloat(newPrice),
                              capacity: parseInt(newCapacity),
                              stars: parseInt(newStars),
                              breakfast: newBreakfast,
                              image_url: newImageUrl,
                              description: newDescription
                          })
                      })
                      .then(response => response.json())
                      .then(data => {
                          alert(data.message);
                          if (data.success) {
                              loadAdminRooms(); // Tải lại danh sách
                          }
                      })
                      .catch(error => console.error('Error updating room:', error));
                  }
              })
              .catch(error => console.error('Error fetching room for edit:', error));
      };

      window.deleteAdminRoom = function(id) { // Đặt hàm vào window scope
        if (confirm('Bạn có chắc chắn muốn xóa phòng này?')) {
          fetch(`api/rooms.php?id=${id}`, {
            method: 'DELETE',
          })
            .then(response => response.json())
            .then(data => {
              alert(data.message);
              if (data.success) {
                loadAdminRooms(); // Tải lại danh sách
              }
            })
            .catch(error => console.error('Error deleting room:', error));
        }
      };

      // === Quản Lý Đặt Phòng ===
      function loadBookings() {
        fetch('api/bookings.php') // Gọi API PHP
          .then(response => response.json())
          .then(bookings => {
            let totalRevenue = 0;
            const bookingTableBody = document.querySelector('#booking-table tbody');
            bookingTableBody.innerHTML = '';
            bookings.forEach(booking => {
              const row = bookingTableBody.insertRow();
              row.innerHTML = `
                <td>${booking.id}</td>
                <td>${booking.customer_name}</td>
                <td>${booking.room_name} (${booking.room_type})</td>
                <td>${new Date(booking.checkin_date).toLocaleDateString('vi-VN')}</td>
                <td>${new Date(booking.checkout_date).toLocaleDateString('vi-VN')}</td>
                <td>${parseFloat(booking.total_price).toLocaleString('vi-VN')} ₫</td>
                <td>
                  <select onchange="updateBookingStatus(${booking.id}, this.value)">
                    <option value="Đã đặt" ${booking.status === 'Đã đặt' ? 'selected' : ''}>Đã đặt</option>
                    <option value="Đã hủy" ${booking.status === 'Đã hủy' ? 'selected' : ''}>Đã hủy</option>
                    <option value="Đã nhận phòng" ${booking.status === 'Đã nhận phòng' ? 'selected' : ''}>Đã nhận phòng</option>
                    <option value="Đã trả phòng" ${booking.status === 'Đã trả phòng' ? 'selected' : ''}>Đã trả phòng</option>
                  </select>
                </td>
                <td>
                  <button onclick="deleteBooking(${booking.id})" class="btn-delete">Xóa</button>
                </td>
              `;
              // Chỉ tính vào doanh thu nếu trạng thái không phải là 'Đã hủy'
              if (booking.status !== 'Đã hủy') {
                totalRevenue += parseFloat(booking.total_price);
              }
            });
            document.getElementById('unfiltered-revenue').textContent = totalRevenue.toLocaleString('vi-VN') + ' ₫';
            document.getElementById('filtered-revenue').textContent = totalRevenue.toLocaleString('vi-VN') + ' ₫'; // Khởi tạo ban đầu
          })
          .catch(error => console.error('Error loading bookings:', error));
      }

      window.updateBookingStatus = function(id, newStatus) { // Đặt hàm vào window scope
        fetch('api/bookings.php', {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id: id, status: newStatus }),
        })
          .then(response => response.json())
          .then(data => {
            alert(data.message);
            if (data.success) {
              loadBookings(); // Tải lại danh sách
            }
          })
          .catch(error => console.error('Error updating booking status:', error));
      };

      window.deleteBooking = function(id) { // Đặt hàm vào window scope
        if (confirm('Bạn có chắc chắn muốn xóa đặt phòng này?')) {
          fetch(`api/bookings.php?id=${id}`, {
            method: 'DELETE',
          })
            .then(response => response.json())
            .then(data => {
              alert(data.message);
              if (data.success) {
                loadBookings(); // Tải lại danh sách
              }
            })
            .catch(error => console.error('Error deleting booking:', error));
        }
      };

      // Chức năng lọc doanh thu
      window.filterRevenue = function() { // Đặt hàm vào window scope
        const startDateStr = document.getElementById('start-date').value;
        const endDateStr = document.getElementById('end-date').value;

        let startDate = startDateStr ? new Date(startDateStr) : null;
        let endDate = endDateStr ? new Date(endDateStr) : null;
        if (endDate) {
            endDate.setHours(23, 59, 59, 999); // Đặt đến cuối ngày
        }


        fetch('api/bookings.php') // Lấy lại tất cả booking để lọc client-side
          .then(response => response.json())
          .then(bookings => {
            let total = 0;
            bookings.forEach(booking => {
              const bookingDate = new Date(booking.booked_at); // SỬ DỤNG TRƯỜNG booked_at ĐỂ LỌC
              // Chỉ tính nếu trạng thái không phải 'Đã hủy'
              if (booking.status === 'Đã hủy') {
                  return;
              }

              if (startDate && bookingDate < startDate) return;
              if (endDate && bookingDate > endDate) return;

              const price = parseFloat(booking.total_price);
              if (!isNaN(price)) {
                total += price;
              }
            });
            document.getElementById('filtered-revenue').textContent = total.toLocaleString('vi-VN') + ' ₫';
          })
          .catch(error => console.error('Error filtering revenue:', error));
      };

      window.resetRevenue = function() { // Đặt hàm vào window scope
        document.getElementById('start-date').value = '';
        document.getElementById('end-date').value = '';
        loadBookings(); // Tải lại doanh thu tổng thể (đã bao gồm tính toán tổng doanh thu không lọc)
      };

      // === Quản Lý Tin Nhắn Liên Hệ ===
      function loadContactMessages() {
          fetch('api/contact_messages.php')
              .then(response => {
                  if (!response.ok) {
                      return response.json().then(err => { throw new Error(err.message || 'Lỗi tải tin nhắn liên hệ'); });
                  }
                  return response.json();
              })
              .then(messages => {
                  const messageTableBody = document.querySelector('#contact-messages-table tbody');
                  messageTableBody.innerHTML = '';
                  if (messages.length === 0) {
                      messageTableBody.innerHTML = '<tr><td colspan="4">Không có tin nhắn liên hệ nào.</td></tr>';
                      return;
                  }
                  messages.forEach(message => {
                      const row = messageTableBody.insertRow();
                      row.innerHTML = `
                          <td>${message.name}</td>
                          <td>${message.email}</td>
                          <td>${message.message}</td>
                          <td>${new Date(message.sent_at).toLocaleString('vi-VN')}</td>
                      `;
                  });
              })
              .catch(error => {
                  console.error('Error loading contact messages:', error);
                  alert('Lỗi tải danh sách tin nhắn liên hệ: ' + error.message);
              });
      }

    });
  </script>
</body>
</html>