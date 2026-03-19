@echo off
echo ========================================
echo Setup Database Burger Plenger
echo ========================================
echo.

echo Membuat database 'burger_plenger'...
echo.

cd /d "%~dp0"

echo Mencoba menjalankan migration...
php artisan migrate

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo SUKSES! Database berhasil di-setup
    echo ========================================
    echo.
    echo Database: burger_plenger
    echo Tables: users, cache, jobs, failed_jobs
    echo.
) else (
    echo.
    echo ========================================
    ERROR: Migration gagal!
    echo ========================================
    echo.
    echo Pastikan:
    echo 1. Laragon sudah berjalan
    echo 2. MySQL sudah start di Laragon
    echo 3. Database 'burger_plenger' sudah dibuat
    echo.
    echo Untuk membuat database manual:
    echo 1. Buka phpMyAdmin (http://localhost/phpmyadmin)
    echo 2. Klik "New" di sidebar kiri
    echo 3. Masukkan nama: burger_plenger
    echo 4. Klik "Create"
    echo 5. Jalankan script ini lagi
    echo.
)

pause