# Shop Demo - Mini E-commerce Website

Website mini "Shop Demo" được xây dựng bằng PHP với đầy đủ các chức năng theo yêu cầu bài tập.

## 🚀 Tính năng

### Chức năng bắt buộc
- ✅ **Đăng nhập (login.php)**: Xác thực người dùng với username/password
- ✅ **Bảo vệ trang**: Dashboard, Products, Cart chỉ truy cập được khi đã đăng nhập
- ✅ **Remember me**: Lưu username trong cookie 7 ngày
- ✅ **Logout**: Xóa session và cookie, có CSRF protection
- ✅ **Flash messages**: Hiển thị thông báo một lần sau login/logout
- ✅ **Products + Mini Cart**: Danh sách sản phẩm, thêm vào giỏ, cập nhật số lượng, xóa sản phẩm

### Yêu cầu kỹ thuật
- ✅ Mật khẩu được hash bằng `password_hash()` và verify bằng `password_verify()`
- ✅ Các thao tác thay đổi trạng thái (logout, cập nhật giỏ hàng) sử dụng POST
- ✅ Sử dụng `htmlspecialchars()` để chống XSS
- ✅ Code được tách file hợp lý trong thư mục `includes/`
- ✅ Giao diện đẹp với Bootstrap 5 và CSS tùy chỉnh

### Tính năng nâng cao (bonus)
- ✅ **Phân quyền role**: Admin thấy "Admin Panel" trong menu, user thường không thấy

## 📁 Cấu trúc thư mục

```
lab05_hw/
├── login.php              # Trang đăng nhập
├── dashboard.php          # Trang chủ (cần đăng nhập)
├── products.php           # Danh sách sản phẩm
├── cart.php               # Giỏ hàng
├── logout.php             # Xử lý đăng xuất
├── includes/
│   ├── auth.php          # Hàm xác thực và bảo vệ trang
│   ├── flash.php         # Flash messages
│   ├── csrf.php          # CSRF token
│   ├── users.php         # Dữ liệu người dùng
│   ├── products.php      # Dữ liệu sản phẩm
│   ├── cart.php          # Hàm xử lý giỏ hàng
│   ├── header.php        # Header chung
│   └── footer.php        # Footer chung
└── README.md
```

## 🔑 Tài khoản test

- **Admin**: `admin` / `admin123` (có quyền admin)
- **User**: `student` / `student123` (quyền user thường)

## 🎨 Giao diện

- Sử dụng Bootstrap 5 cho responsive design
- Gradient background đẹp mắt
- Card design với hover effects
- Icons từ Bootstrap Icons
- Màu sắc hiện đại và dễ nhìn

## 🔒 Bảo mật

- CSRF protection cho logout và xóa tất cả giỏ hàng
- Password hashing với `password_hash()`
- XSS protection với `htmlspecialchars()`
- Session-based authentication
- Page protection cho các trang cần đăng nhập

## 📝 Cách sử dụng

1. Đặt project vào thư mục web server (ví dụ: `C:\xampp\htdocs\lab05_hw`)
2. Truy cập `http://localhost/lab05_hw/login.php`
3. Đăng nhập với một trong các tài khoản test
4. Khám phá các tính năng:
   - Xem sản phẩm
   - Thêm vào giỏ hàng
   - Cập nhật số lượng
   - Xóa sản phẩm
   - Xóa tất cả giỏ hàng

## ✨ Tính năng nổi bật

- **Mini Cart Badge**: Hiển thị số lượng sản phẩm trong giỏ hàng trên navbar
- **Responsive Design**: Hoạt động tốt trên mọi thiết bị
- **Flash Messages**: Thông báo đẹp mắt với icons
- **Remember Username**: Tự động điền username lần đăng nhập sau
- **Role-based UI**: Admin thấy thêm menu "Admin Panel"

---

**Lưu ý**: Đây là project demo, không sử dụng database. Dữ liệu được lưu trong session và mảng PHP.
