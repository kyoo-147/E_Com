# 🍔 FastFood Store - Website Đặt Đồ Ăn Nhanh

## Mô tả dự án

FastFood Store là website đặt đồ ăn nhanh trực tuyến được xây dựng bằng PHP thuần và MySQL, với giao diện responsive sử dụng Bootstrap 5. Website chuyên cung cấp các món ăn nhanh như Burger, Gà rán, Pizza, Đồ uống và các combo hấp dẫn.

## Công nghệ sử dụng

- **Backend**: PHP 8.0+
- **Database**: MySQL 5.7+/8.x
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **JavaScript**: Vanilla JS
- **Icons**: Bootstrap Icons

## Cấu trúc dự án

```
FastFood_Store/
├── public/                 # Document root
│   ├── index.php          # Router chính
│   ├── css/               # CSS files (style.css)
│   ├── js/                # JavaScript files (script.js)
│   └── images/            # Hình ảnh sản phẩm
├── app/
│   ├── Controllers/       # Controllers (Auth, Product, Cart, etc.)
│   ├── Models/           # Models (User, Product, CartItem)
│   ├── Views/            # Views (home, product_detail, cart)
│   └── Helpers/          # Helper classes (Validator, SessionHelper)
├── config/               # Cấu hình database và website
├── scripts/              # Scripts tạo database và dữ liệu mẫu
├── storage/              # Lưu trữ files upload
└── docs/                 # Tài liệu hướng dẫn
```

## Chức năng chính

### 1. Giao diện FastFood
- ✅ Trang chủ với banner đồ ăn nhanh hấp dẫn
- ✅ Menu sidebar có thể thu gọn (collapsible)
- ✅ 6 danh mục chính: Burger, Gà rán, Pizza, Đồ uống, Tráng miệng, Combo
- ✅ Header với logo FastFood Store và navigation
- ✅ Footer thông tin liên hệ cửa hàng
- ✅ Responsive design tối ưu cho mobile

### 2. Quản lý khách hàng
- ✅ Đăng ký tài khoản mới
- ✅ Đăng nhập/Đăng xuất an toàn
- ✅ Validation form đầy đủ (email, số điện thoại)
- ✅ Session management cho đơn hàng

### 3. Sản phẩm đồ ăn nhanh
- ✅ 30 món ăn đa dạng với hình ảnh thật
- ✅ Phân loại theo 6 nhóm thực phẩm
- ✅ Trang chi tiết món ăn với mô tả và giá cả
- ✅ Tìm kiếm món ăn theo tên
- ✅ Giá cả rõ ràng (đơn vị VNĐ)
- ✅ Phân nhóm món ăn (mới, bán chạy, khuyến mãi)
- ✅ Trang chi tiết từng món ăn
- ✅ Tìm kiếm món ăn nhanh chóng

### 4. Giỏ hàng đặt món
- ✅ Thêm món ăn vào giỏ hàng
- ✅ Cập nhật số lượng món ăn
- ✅ Xóa món khỏi giỏ hàng
- ✅ Lưu đơn hàng theo session/user
- ✅ Chuyển đổi giỏ hàng khi đăng nhập
- ✅ Tính tổng tiền tự động

### 5. Liên hệ cửa hàng
- ✅ Form liên hệ đặt bàn/góp ý
- ✅ Thông tin địa chỉ các chi nhánh
- ✅ Hotline đặt hàng nhanh

### 6. Bảo mật thực phẩm & thông tin
- ✅ Mã hóa mật khẩu khách hàng (bcrypt)
- ✅ Bảo vệ database với Prepared statements
- ✅ Chống tấn công XSS
- ✅ Kiểm tra input validation nghiêm ngặt

## 🚀 Cài đặt nhanh trên Windows

### Yêu cầu hệ thống
- Windows 10/11
- XAMPP (Apache + MySQL + PHP 8.0+)
- 2GB dung lượng trống

### ⚡ Setup siêu nhanh (5 phút)

1. **Cài XAMPP**
   ```
   Tải: https://www.apachefriends.org/download.html
   Cài vào: C:\xampp
   Start: Apache + MySQL
   ```

2. **Copy source code**
   ```
   Copy thư mục vào: C:\xampp\htdocs\fastfood\
   ```

3. **Tạo database**
   ```
   Vào: http://localhost/phpmyadmin
   Tạo database: shop_db
   Import: scripts/setup_database.sql
   ```

4. **Chạy setup tự động**
   ```cmd
   cd C:\xampp\htdocs\fastfood
   setup.bat
   ```

5. **Truy cập website**
   ```
   http://localhost/fastfood/public
   ```

### 📱 Truy cập nhanh
- **Trang chủ:** http://localhost/fastfood/public
- **Đăng nhập:** http://localhost/fastfood/public/login
- **Đăng ký:** http://localhost/fastfood/public/register
- **Quản trị DB:** http://localhost/phpmyadmin

## 🗄️ Cấu trúc Database FastFood

### Bảng `users` - Khách hàng
- Quản lý thông tin khách hàng đăng ký
- Mật khẩu được mã hóa an toàn (bcrypt)
- Email và username duy nhất

### Bảng `products` - Món ăn
- 30 món ăn đa dạng với hình ảnh thật
- 6 nhóm: burger, ga_ran, pizza, do_uong, trang_mieng, combo
- Thông tin giá cả, mô tả chi tiết
- SKU và trạng thái hoạt động

### Bảng `contact_messages` - Liên hệ
- Lưu trữ phản hồi khách hàng
- Đặt bàn, góp ý, khiếu nại
- Validation đầy đủ thông tin

### Bảng `cart_items` - Giỏ hàng
- Quản lý đơn hàng tạm thời
- Hỗ trợ khách vãng lai và thành viên
- Tự động chuyển đổi khi đăng nhập

## 🍟 Menu FastFood Store

### 🍔 Burger (7 món)
- Big Burger Classic, Cheese Burger, Chicken Burger, Fish Burger, Veggie Burger, Double Beef Burger, Bacon Burger

### 🍗 Gà rán (5 món)  
- Gà rán giòn, Gà rán cay, Cánh gà BBQ, Gà popcorn, Gà rán mật ong

### 🍕 Pizza (6 món)
- Pizza Margherita, Pepperoni, Hawaiian, Hải sản, Thịt, Rau củ

### 🥤 Đồ uống (6 món)
- Coca Cola, Pepsi, Sprite, Trà đá, Nước cam, Café đá

### 🍰 Tráng miệng (3 món)
- Kem vanilla, Bánh flan, Chè đậu đỏ

### 🎯 Combo (3 món)
- Combo Burger + Khoai + Nước, Combo Gà + Cơm + Nước, Combo Pizza + Salad + Nước

## ✨ Tính năng đặc biệt

### 1. Giao diện FastFood chuyên nghiệp
- Thiết kế theo chủ đề đồ ăn nhanh
- Menu sidebar có thể thu gọn (collapsible)
- Màu sắc và font chữ tối ưu cho ngành F&B
- Banner hấp dẫn với hình ảnh món ăn

### 2. Trải nghiệm khách hàng tốt
- Đặt món nhanh chóng với giỏ hàng AJAX
- Thông báo real-time khi thêm món
- Animation mượt mà khi thao tác
- Loading states cho các thao tác

### 3. Tối ưu SEO cho nhà hàng
- URL thân thiện cho món ăn
- Meta tags cho từng loại món
- Structured data cho menu

### 4. Hiệu suất cao
- CSS/JS được tối ưu
- Lazy loading cho hình ảnh món ăn
- Database queries hiệu quả
- Cache static resources

## 🧪 Testing & Quality

### Checklist kiểm tra chức năng
- ✅ Đăng ký: validate email, password, số điện thoại
- ✅ Đăng nhập: authentication chính xác
- ✅ Đặt món: thêm/xóa/cập nhật giỏ hàng
- ✅ Liên hệ: form validation đầy đủ
- ✅ Migration cart: từ guest sang user
- ✅ Hiển thị: 30 món ăn với đầy đủ thông tin

### Hỗ trợ trình duyệt
- ✅ Chrome 90+ (Recommended)
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ✅ Mobile browsers

## 👥 Thông tin dự án

**FastFood Store** - Website đặt đồ ăn nhanh trực tuyến
- **Phiên bản:** 2.0
- **Ngôn ngữ:** Tiếng Việt
- **Mô hình:** MVC Pattern với PHP thuần
- **Database:** MySQL với 30+ món ăn thực tế

## 📞 Liên hệ & Hỗ trợ

### Thông tin FastFood Store
- **Website:** http://localhost/fastfood/public
- **Email:** admin@fastfood.com
- **Hotline đặt hàng:** 1900-FASTFOOD
- **Địa chỉ:** 123 Nguyễn Văn Linh, Quận 7, TP.HCM

### Hỗ trợ kỹ thuật
- **Hướng dẫn chi tiết:** `WINDOWS_SETUP_GUIDE.md`
- **Setup nhanh:** `HUONG_DAN_NHANH_WINDOWS.md`
- **Tài liệu kỹ thuật:** Thư mục `docs/`

## 📄 License & Sử dụng

Dự án FastFood Store được phát triển cho mục đích:
- ✅ Học tập và nghiên cứu
- ✅ Demo website đồ ăn nhanh
- ✅ Tham khảo code PHP MVC
- ❌ Không sử dụng commercial chưa optimization bảo mật

---

## 🎯 Quick Start Guide

```bash
# Windows Quick Setup
1. Cài XAMPP → Start Apache + MySQL
2. Copy source → C:\xampp\htdocs\fastfood\
3. Tạo DB shop_db → Import scripts/setup_database.sql  
4. Chạy: setup.bat
5. Truy cập: http://localhost/fastfood/public
```

**🍔 Chúc bạn thành công với FastFood Store! 🍟**
