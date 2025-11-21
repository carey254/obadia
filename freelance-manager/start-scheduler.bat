@echo off
echo ========================================
echo OBADIA - Starting Email Notification Scheduler
echo ========================================
echo.
echo This will check for task deadlines every hour
echo and send email notifications automatically.
echo.
echo Press Ctrl+C to stop the scheduler
echo.
echo ========================================
echo.

cd /d "%~dp0"
php artisan schedule:work

pause

