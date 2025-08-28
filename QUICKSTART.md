# 🍔 HƯỚNG DẪN NHANH - FASTFOOD STORE

## ⚡ Setup siêu nhanh (5 phút)

### 🪟 Trên Windows (Khuyến nghị):
```cmd
# Bước 1: Cài XAMPP từ https://www.apachefriends.org/
# Bước 2: Start Apache + MySQL trong XAMPP Control Panel
# Bước 3: Copy source vào C:\xampp\htdocs\fastfood\
# Bước 4: Chạy setup tự động
cd C:\xampp\htdocs\fastfood
setup.bat
```

### 🐧 Trên Linux/MacOS:
```bash
# Chạy script setup tự động
./setup.sh
```

### 🔧 Thiết lập thủ công (nếu cần):

1. **Tạo database FastFood:**
```sql
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ecom_user'@'localhost' IDENTIFIED BY 'ecom_password';
GRANT ALL PRIVILEGES ON shop_db.* TO 'ecom_user'@'localhost';
FLUSH PRIVILEGES;
USE shop_db;
SOURCE scripts/setup_database.sql;
```

2. **Cấu hình FastFood Store trong `config/config.php`:**
```php
'db_host' => '127.0.0.1',
'db_name' => 'shop_db',
'db_user' => 'ecom_user',
'db_pass' => 'ecom_password',
'site_name' => 'FastFood Store',
'admin_email' => 'admin@fastfood.com'
```

3. **Tạo 30 món ăn mẫu:**
```bash
cd scripts
php seed_products.php
```

## 🚀 Khởi động FastFood Store

### 🔥 Sử dụng PHP built-in server (phát triển):
```bash
cd public
php -S localhost:8000
```

### 🌐 Sử dụng XAMPP (Windows):
```
1. Mở XAMPP Control Panel
2. Start Apache + MySQL  
3. Truy cập: http://localhost/fastfood/public
```

### 🖥️ Sử dụng Apache/Nginx:
- Trỏ document root về thư mục `public/`
- Đảm bảo mod_rewrite đã được bật (Apache)
- Cấu hình virtual host cho fastfood.local

## 🍟 Truy cập FastFood Store

### 📱 URL chính:
- **🏠 Trang chủ:** http://localhost:8000 hoặc http://localhost/fastfood/public/
- **👤 Đăng nhập:** http://localhost:8000/login
- **📝 Đăng ký:** http://localhost:8000/register
- **🛒 Giỏ hàng:** http://localhost:8000/cart
- **📞 Liên hệ:** http://localhost:8000/contact

### 🍔 Menu FastFood:
- **Burger:** http://localhost:8000/category/burger
- **Gà rán:** http://localhost:8000/category/ga_ran  
- **Pizza:** http://localhost:8000/category/pizza
- **Đồ uống:** http://localhost:8000/category/do_uong
- **Tráng miệng:** http://localhost:8000/category/trang_mieng
- **Combo:** http://localhost:8000/category/combo

## 🔧 Thông tin kỹ thuật

### 🌐 Cấu trúc URL FastFood:
- `/` - Trang chủ FastFood Store
- `/login` - Đăng nhập khách hàng
- `/register` - Đăng ký thành viên
- `/product/{id}` - Chi tiết món ăn
- `/category/{type}` - Danh mục thực phẩm
- `/cart` - Giỏ hàng đặt món
- `/contact` - Liên hệ cửa hàng
- `/search?q={keyword}` - Tìm kiếm món ăn

### 🗄️ Database FastFood được tạo:
- `users` - Thông tin khách hàng (đã mã hóa password)
- `products` - **30 món ăn thật** với hình ảnh
- `cart_items` - Giỏ hàng đặt món
- `contact_messages` - Phản hồi khách hàng

### 👤 Tài khoản demo:
- **Khách hàng:** Đăng ký mới qua `/register`
- **Quản trị:** Truy cập phpMyAdmin để quản lý database
- **Không có admin mặc định** - tự tạo qua đăng ký

### 📊 Thống kê sản phẩm:
- **🍔 Burger:** 7 loại (Big Burger, Cheese Burger, etc.)
- **🍗 Gà rán:** 5 loại (Gà giòn, Gà cay, Cánh gà BBQ, etc.)
- **🍕 Pizza:** 6 loại (Margherita, Pepperoni, Hawaiian, etc.)
- **🥤 Đồ uống:** 6 loại (Coca, Pepsi, Sprite, etc.)
- **🍰 Tráng miệng:** 3 loại (Kem, Flan, Chè đậu đỏ)
- **🎯 Combo:** 3 loại (Burger+Khoai+Nước, etc.)

## 🆘 Khắc phục sự cố

### ❌ Lỗi kết nối database:
1. ✅ Kiểm tra MySQL đã khởi động trong XAMPP
2. ✅ Xác nhận thông tin trong `config/config.php`
3. ✅ Đảm bảo database `shop_db` đã được tạo
4. ✅ Kiểm tra user `ecom_user` có quyền truy cập

### 🔍 Lỗi 404 - Page not found:
1. ✅ Kiểm tra URL: `http://localhost/fastfood/public` (có `/public`)
2. ✅ Đảm bảo file `.htaccess` trong thư mục `public/`
3. ✅ Đảm bảo mod_rewrite đã được bật (Apache)
4. ✅ Kiểm tra XAMPP document root

### 🔐 Lỗi permission (Linux/MacOS):
```bash
chmod -R 755 storage/
chmod -R 755 public/
chown -R www-data:www-data storage/
```

### 🚫 Apache không khởi động (Windows):
1. ✅ Tắt Skype (chiếm port 80)
2. ✅ Tắt IIS nếu có
3. ✅ Đổi port Apache thành 8080 trong XAMPP Config

### 🗄️ MySQL không khởi động:
1. ✅ Kiểm tra Windows Services
2. ✅ Restart XAMPP Control Panel
3. ✅ Restart máy tính

## 📞 Liên hệ & Hỗ trợ

### 🍔 FastFood Store Support:
- **📧 Email:** admin@fastfood.com
- **📱 Hotline:** 1900-FASTFOOD
- **🌐 Website:** http://localhost/fastfood/public
- **📍 Địa chỉ:** 123 Nguyễn Văn Linh, Quận 7, TP.HCM

### 📚 Tài liệu bổ sung:
- **Setup Windows chi tiết:** `WINDOWS_SETUP_GUIDE.md`
- **Hướng dẫn nhanh:** `HUONG_DAN_NHANH_WINDOWS.md`
- **Tài liệu kỹ thuật:** Thư mục `docs/`

---

## 🎯 **TÓM TẮT 4 BƯỚC:**
```
1. 📥 Cài XAMPP → Start Apache + MySQL
2. 📁 Copy source → C:\xampp\htdocs\fastfood\  
3. 🗄️ Tạo DB shop_db → Import setup_database.sql
4. ⚡ Chạy setup.bat → Hoàn tất!
```

**🍔 Truy cập: http://localhost/fastfood/public 🍟**

*Phát triển bởi FastFood Store Team - 2025*
