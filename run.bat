@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo Запуск презентации: http://localhost:8000
echo Для остановки закройте это окно или нажмите Ctrl+C
start "" http://localhost:8000
php -S localhost:8000
pause
