# 🍔 FastFood Store - Hướng Dẫn Setup Windows

## ✅ **BƯỚC 1: CÀI XAMPP**
1. Tải XAMPP: https://www.apachefriends.org/download.html
2. Cài vào `C:\xampp` (giữ nguyên mặc định)
3. Mở XAMPP Control Panel → Start **Apache** và **MySQL**

## ✅ **BƯỚC 2: COPY SOURCE CODE**
1. Copy thư mục `E_Com` vào `C:\xampp\htdocs\`
2. Đổi tên thành `fastfood`: `C:\xampp\htdocs\fastfood\`

## ✅ **BƯỚC 3: TẠO DATABASE**
1. Mở trình duyệt → http://localhost/phpmyadmin
2. Click **New** → Tạo database tên `shop_db`
3. Chọn `shop_db` → Tab **Import** → Chọn file `scripts/setup_database.sql` → **Go**

## ✅ **BƯỚC 4: CHẠY SETUP TỰ ĐỘNG**
Mở **Command Prompt** (cmd):
```cmd
cd C:\xampp\htdocs\fastfood
setup.bat
```

## 🚀 **HOÀN TẤT - TRUY CẬP WEBSITE**
Mở trình duyệt:
- **Trang chủ:** http://localhost/fastfood/public
- **Đăng nhập:** http://localhost/fastfood/public/login

---

## 🔧 **NẾU GẶP LỖI**

### Lỗi Apache không khởi động:
- Tắt Skype (dùng port 80)
- Hoặc đổi port Apache: Config → httpd.conf → `Listen 8080`

### Lỗi MySQL không khởi động:
- Kiểm tra Windows Services → MySQL đã chạy chưa
- Restart máy tính và thử lại

### Lỗi "Page not found":
Kiểm tra URL đúng: `http://localhost/fastfood/public` (có `/public` cuối)

---

## 📋 **THÔNG TIN WEBSITE**
- **30 món ăn** đã được tạo sẵn
- **6 danh mục:** Burger, Gà rán, Pizza, Đồ uống, Tráng miệng, Combo
- **Tài khoản test:** Tạo mới qua trang Register
- **Quản trị:** Database qua phpMyAdmin

## 📞 **HỖ TRỢ**
Nếu cần hỗ trợ, check file `WINDOWS_SETUP_GUIDE.md` để có hướng dẫn chi tiết hơn.
