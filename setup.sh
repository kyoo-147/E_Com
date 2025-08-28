#!/bin/bash - Dành cho Ubuntu

# Setup script cho Website Bán Hàng Trực Tuyến
echo "=== SETUP WEBSITE BÁN HÀNG TRỰC TUYẾN ==="
echo

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check PHP version
print_status "Kiểm tra phiên bản PHP..."
php_version=$(php -v | head -n 1 | cut -d ' ' -f 2 | cut -c 1-3)
if (( $(echo "$php_version 8.0" | awk '{print ($1 >= $2)}') )); then
    print_status "PHP version: $php_version ✓"
else
    print_error "Yêu cầu PHP 8.0 trở lên. Phiên bản hiện tại: $php_version"
    exit 1
fi

# Check MySQL/MariaDB
print_status "Kiểm tra MySQL/MariaDB..."
if command -v mysql >/dev/null 2>&1; then
    print_status "MySQL/MariaDB đã được cài đặt ✓"
else
    print_warning "MySQL/MariaDB chưa được cài đặt hoặc không có trong PATH"
fi

# Database setup
print_status "Thiết lập cơ sở dữ liệu..."
echo -n "Nhập username MySQL (mặc định: root): "
read db_user
db_user=${db_user:-root}

echo -n "Nhập password MySQL: "
read -s db_pass
echo

echo -n "Nhập tên database (mặc định: shop_db): "
read db_name
db_name=${db_name:-shop_db}

# Create database
print_status "Đang tạo database '$db_name'..."
mysql -u "$db_user" -p"$db_pass" -e "CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null

if [ $? -eq 0 ]; then
    print_status "Database đã được tạo thành công ✓"
else
    print_error "Không thể tạo database. Vui lòng kiểm tra thông tin đăng nhập MySQL."
    exit 1
fi

# Import database schema
print_status "Đang import schema database..."
mysql -u "$db_user" -p"$db_pass" "$db_name" < scripts/create_database.sql 2>/dev/null

if [ $? -eq 0 ]; then
    print_status "Schema database đã được import thành công ✓"
else
    print_error "Không thể import schema database."
    exit 1
fi

# Update config file
print_status "Đang cập nhật file cấu hình..."
cat > config/config.php << EOF
<?php
return [
    'db_host' => '127.0.0.1',
    'db_name' => '$db_name',
    'db_user' => '$db_user',
    'db_pass' => '$db_pass',
    'base_url' => 'http://localhost/E_Com/public',
    'upload_path' => __DIR__ . '/../storage/uploads/',
    'site_name' => 'Shop Online',
    'admin_email' => 'admin@shop.com'
];
EOF

print_status "File cấu hình đã được cập nhật ✓"

# Create sample products
print_status "Đang tạo dữ liệu sản phẩm mẫu..."
cd scripts
php seed_products.php

if [ $? -eq 0 ]; then
    print_status "Dữ liệu sản phẩm mẫu đã được tạo ✓"
else
    print_error "Không thể tạo dữ liệu sản phẩm mẫu."
fi

cd ..

# Set permissions
print_status "Đang thiết lập quyền truy cập..."
chmod -R 755 storage/
chmod -R 755 public/
print_status "Quyền truy cập đã được thiết lập ✓"

# Final instructions
echo
echo "=== THIẾT LẬP HOÀN TẤT ==="
echo
print_status "Website đã được thiết lập thành công!"
echo
echo -e "${BLUE}Hướng dẫn tiếp theo:${NC}"
echo "1. Khởi động web server (Apache/Nginx)"
echo "2. Trỏ document root về thư mục 'public/'"
echo "3. Truy cập website qua trình duyệt"
echo
echo -e "${BLUE}URL truy cập:${NC}"
echo "- Trang chủ: http://localhost/E_Com/public/"
echo "- Đăng nhập: http://localhost/E_Com/public/login"
echo "- Đăng ký: http://localhost/E_Com/public/register"
echo
echo -e "${BLUE}Tài khoản demo:${NC}"
echo "- Bạn có thể đăng ký tài khoản mới qua trang đăng ký"
echo
echo -e "${BLUE}Thông tin kỹ thuật:${NC}"
echo "- Database: $db_name"
echo "- 30 sản phẩm mẫu đã được tạo"
echo "- Tất cả chức năng đã sẵn sàng sử dụng"
echo
print_status "Chúc bạn sử dụng website thành công!"
