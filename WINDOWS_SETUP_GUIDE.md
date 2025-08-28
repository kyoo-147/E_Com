# 🍔 FastFood Store - Hướng Dẫn Cài Đặt Trên Windows

## 📋 Yêu Cầu Hệ Thống

- **Windows 10/11** (64-bit)
- **RAM:** Tối thiểu 4GB
- **Ổ cứng:** Ít nhất 2GB trống
- **Kết nối Internet** để tải các package

---

## 🛠️ Bước 1: Cài Đặt XAMPP

### 1.1 Tải XAMPP
- Truy cập: [https://www.apachefriends.org/download.html](https://www.apachefriends.org/download.html)
- Tải **XAMPP for Windows** (phiên bản mới nhất với PHP 8.x)
- File tải về: `xampp-windows-x64-8.x.x-installer.exe`

### 1.2 Cài Đặt XAMPP
1. **Chạy file installer** với quyền Administrator
2. **Chọn components:**
   ```
   ✅ Apache
   ✅ MySQL
   ✅ PHP
   ✅ phpMyAdmin
   ❌ Tomcat (không cần)
   ❌ Perl (không cần)
   ```
3. **Chọn thư mục cài đặt:** `C:\xampp` (mặc định)
4. **Bỏ tick** "Learn more about Bitnami"
5. Click **Next** và **Install**
6. Sau khi cài xong, click **Finish**

### 1.3 Khởi Động XAMPP
1. Mở **XAMPP Control Panel**
2. Click **Start** cho:
   - ✅ **Apache** (Port: 80, 443)
   - ✅ **MySQL** (Port: 3306)
3. Kiểm tra trạng thái: Cả 2 service có background màu xanh

---

## 📁 Bước 2: Chuẩn Bị Source Code

### 2.1 Tải Source Code
```bash
# Nếu có Git
git clone [repository-url] C:\xampp\htdocs\fastfood

# Hoặc tải ZIP và giải nén vào:
C:\xampp\htdocs\fastfood\
```

### 2.2 Cấu Trúc Thư Mục
```
C:\xampp\htdocs\fastfood\
├── app/
├── config/
├── public/
├── scripts/
├── storage/
├── README.md
├── setup.bat
└── ...
```

---

## 🗄️ Bước 3: Thiết Lập Database

### 3.1 Tạo Database
1. Mở trình duyệt, truy cập: `http://localhost/phpmyadmin`
2. Click **New** bên trái
3. **Database name:** `shop_db`
4. **Collation:** `utf8mb4_unicode_ci`
5. Click **Create**

### 3.2 Tạo User Database
```sql
-- Chạy trong SQL tab của phpMyAdmin
CREATE USER 'ecom_user'@'localhost' IDENTIFIED BY 'ecom_password';
GRANT ALL PRIVILEGES ON shop_db.* TO 'ecom_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3.3 Import Database Structure
1. Chọn database `shop_db`
2. Click tab **Import**
3. Click **Choose File**
4. Chọn file: `C:\xampp\htdocs\fastfood\scripts\setup_database.sql`
5. Click **Go**

---

## ⚙️ Bước 4: Cấu Hình Website

### 4.1 Cấu Hình Config
Mở file `config/config.php` và kiểm tra:
```php
<?php
return [
    'db_host' => '127.0.0.1',
    'db_name' => 'shop_db',
    'db_user' => 'ecom_user',
    'db_pass' => 'ecom_password',
    'base_url' => 'http://localhost/fastfood/public',
    'upload_path' => __DIR__ . '/../storage/uploads/',
    'site_name' => 'FastFood Store',
    'admin_email' => 'admin@fastfood.com'
];
```

### 4.2 Tạo Dữ Liệu Mẫu
Mở **Command Prompt** hoặc **PowerShell:**
```cmd
cd C:\xampp\htdocs\fastfood\scripts
C:\xampp\php\php.exe seed_products.php
```

Hoặc chạy script setup:
```cmd
cd C:\xampp\htdocs\fastfood
setup.bat
```

---

## 🚀 Bước 5: Chạy Website

### 5.1 Khởi Động Website
1. **Đảm bảo Apache và MySQL đang chạy** trong XAMPP Control Panel
2. Mở trình duyệt và truy cập:
   ```
   http://localhost/fastfood/public
   ```

### 5.2 Hoặc Sử Dụng PHP Development Server
Mở Command Prompt:
```cmd
cd C:\xampp\htdocs\fastfood\public
C:\xampp\php\php.exe -S localhost:8000
```
Sau đó truy cập: `http://localhost:8000`

---

## 🔧 Bước 6: Kiểm Tra và Debug

### 6.1 Kiểm Tra Hoạt Động
- ✅ **Trang chủ:** Hiển thị danh sách món ăn
- ✅ **Menu:** Có thể click vào các danh mục (Burger, Gà rán, Pizza...)
- ✅ **Tìm kiếm:** Có thể tìm kiếm món ăn
- ✅ **Giỏ hàng:** Có thể thêm món vào giỏ
- ✅ **Đăng ký/Đăng nhập:** Form hoạt động bình thường

### 6.2 Nếu Gặp Lỗi

#### Lỗi 404 - Not Found
```
Giải pháp:
1. Kiểm tra URL: http://localhost/fastfood/public
2. Đảm bảo Apache đang chạy
3. Kiểm tra file .htaccess trong thư mục public/
```

#### Lỗi Database Connection
```
Giải pháp:
1. Kiểm tra MySQL đang chạy
2. Kiểm tra thông tin trong config/config.php
3. Đảm bảo user 'ecom_user' đã được tạo
```

#### Lỗi Permission
```
Giải pháp:
1. Click chuột phải vào thư mục fastfood
2. Properties → Security → Edit
3. Thêm quyền Full Control cho Users
```

---

## 📱 Bước 7: Tính Năng Website

### 7.1 Thực Đơn Đa Dạng
- 🍔 **Burger:** 5 loại burger đặc biệt
- 🍗 **Gà rán:** 5 món gà rán giòn ngon
- 🍕 **Pizza:** 5 loại pizza đa dạng
- 🥤 **Đồ uống:** 5 loại nước giải khát
- 🍰 **Tráng miệng:** 5 món desert hấp dẫn
- 📦 **Combo:** 5 combo tiết kiệm

### 7.2 Tính Năng Chính
- ✅ **Responsive Design:** Hoạt động trên mọi thiết bị
- ✅ **Menu Thu Gọn:** Sidebar có thể thu nhỏ/mở rộng
- ✅ **Tìm Kiếm:** Tìm món ăn theo tên
- ✅ **Giỏ Hàng:** Thêm/xóa/cập nhật món
- ✅ **User System:** Đăng ký/đăng nhập
- ✅ **Contact Form:** Liên hệ đặt hàng

---

## 🆘 Troubleshooting Thường Gặp

### Port Conflicts
```
Lỗi: Apache không start được
Nguyên nhân: Port 80 bị chiếm
Giải pháp:
1. Tắt IIS (Internet Information Services)
2. Hoặc đổi port Apache sang 8080
```

### PHP Extensions
```
Lỗi: Missing PHP extensions
Giải pháp:
1. Mở C:\xampp\php\php.ini
2. Uncomment các dòng:
   - extension=pdo_mysql
   - extension=mysqli
   - extension=mbstring
3. Restart Apache
```

### Virtual Host (Tùy chọn)
Để sử dụng domain custom như `fastfood.local`:

1. **Chỉnh sửa hosts file:**
   ```
   File: C:\Windows\System32\drivers\etc\hosts
   Thêm dòng: 127.0.0.1 fastfood.local
   ```

2. **Cấu hình Virtual Host:**
   ```apache
   # File: C:\xampp\apache\conf\extra\httpd-vhosts.conf
   <VirtualHost *:80>
       DocumentRoot "C:\xampp\htdocs\fastfood\public"
       ServerName fastfood.local
   </VirtualHost>
   ```

3. **Restart Apache** và truy cập: `http://fastfood.local`

---

## 🎉 Kết Luận

Chúc mừng! Bạn đã thành công cài đặt **FastFood Store** trên Windows. Website hiện đã sẵn sàng để:

- 🍔 Xem thực đơn đa dạng
- 🛒 Đặt hàng online 
- 👥 Quản lý tài khoản
- 📞 Liên hệ đặt hàng

**Support:** Nếu gặp vấn đề, hãy kiểm tra lại từng bước hoặc liên hệ để được hỗ trợ!

---

## 📞 Thông Tin Hỗ Trợ

- **Email:** admin@fastfood.com
- **Hotline:** 1900-FOOD
- **Website:** http://localhost/fastfood/public
- **Giờ hỗ trợ:** 6:00 - 23:00 hàng ngày
