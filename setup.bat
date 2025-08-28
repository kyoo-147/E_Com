@echo off
title Setup FastFood Store Website
color 0A

echo.
echo =========================================
echo     FASTFOOD STORE - SETUP SCRIPT
echo     Chuoi do an nhanh hang dau Viet Nam
echo =========================================
echo.

REM Check if running in XAMPP directory
if not exist "C:\xampp\php\php.exe" (
    echo [ERROR] XAMPP chua duoc cai dat hoac khong nam tai C:\xampp
    echo Vui long cai dat XAMPP truoc khi chay script nay
    pause
    exit /b 1
)

echo [INFO] Kiem tra phien ban PHP...
C:\xampp\php\php.exe --version | findstr "PHP"
echo.

REM Database configuration for FastFood Store
echo [INFO] Thiet lap co so du lieu FastFood Store...
set db_user=ecom_user
set db_pass=ecom_password
set db_name=shop_db
if "%db_name%"=="" set db_name=shop_db

REM Create database
echo.
echo [INFO] Dang tao database '%db_name%'...
mysql -u %db_user% -p%db_pass% -e "CREATE DATABASE IF NOT EXISTS %db_name% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" >nul 2>&1

if %errorlevel% equ 0 (
    echo [INFO] Database da duoc tao thanh cong
) else (
    echo [ERROR] Khong the tao database. Vui long kiem tra thong tin dang nhap MySQL.
    pause
    exit /b 1
)

REM Import database schema
echo [INFO] Dang import schema database...
mysql -u %db_user% -p%db_pass% %db_name% < scripts\create_database.sql >nul 2>&1

if %errorlevel% equ 0 (
    echo [INFO] Schema database da duoc import thanh cong
) else (
    echo [ERROR] Khong the import schema database.
    pause
    exit /b 1
)

REM Update config file for FastFood Store
echo [INFO] Dang cap nhat file cau hinh FastFood Store...
(
echo ^<?php
echo return [
echo     'db_host' =^> '127.0.0.1',
echo     'db_name' =^> '%db_name%',
echo     'db_user' =^> '%db_user%',
echo     'db_pass' =^> '%db_pass%',
echo     'base_url' =^> 'http://localhost/fastfood/public',
echo     'upload_path' =^> __DIR__ . '/../storage/uploads/',
echo     'site_name' =^> 'FastFood Store',
echo     'admin_email' =^> 'admin@fastfood.com'
echo ];
) > config\config.php

echo [INFO] File cau hinh da duoc cap nhat cho FastFood Store

REM Update database structure for FastFood
echo [INFO] Dang cap nhat cau truc database cho FastFood Store...
cd scripts
C:\xampp\mysql\bin\mysql.exe -u root -h 127.0.0.1 %db_name% < update_database_for_fastfood.sql

REM Create FastFood products data
echo [INFO] Dang tao du lieu mon an nhanh...
C:\xampp\php\php.exe clear_products.php
C:\xampp\php\php.exe seed_products.php
C:\xampp\php\php.exe update_food_images.php
cd ..

if %errorlevel% equ 0 (
    echo [INFO] Du lieu san pham mau da duoc tao
) else (
    echo [ERROR] Khong the tao du lieu san pham mau.
)

echo.
echo === THIET LAP HOAN TAT ===
echo.
echo [INFO] Website da duoc thiet lap thanh cong!
echo.
echo Huong dan tiep theo:
echo 1. Khoi dong web server ^(Apache/Nginx^)
echo 2. Tro document root ve thu muc 'public/'
echo 3. Truy cap website qua trinh duyet
echo.
echo URL truy cap:
echo - Trang chu: http://localhost/E_Com/public/
echo - Dang nhap: http://localhost/E_Com/public/login
echo - Dang ky: http://localhost/E_Com/public/register
echo.
echo Thong tin ky thuat:
echo - Database: %db_name%
echo - 30 san pham mau da duoc tao
echo - Tat ca chuc nang da san sang su dung
echo.
echo [INFO] Chuc ban su dung website thanh cong!
echo.
pause
