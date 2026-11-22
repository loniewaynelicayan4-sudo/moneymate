@echo off
title MoneyMate
cd /d "%~dp0"

rem Start the Laravel dev server if it is not already running, then open the app.
netstat -ano | findstr /r /c:":8000 .*LISTENING" >nul
if %errorlevel%==0 goto open

set "PHP_EXE=C:\laragon\bin\php\php-8.5.13-Win32-vs17-x64\php.exe"
start "MoneyMate server" /min cmd /c ""%PHP_EXE%" artisan serve --host=127.0.0.1 --port=8000"
timeout /t 3 /nobreak >nul

:open
start "" "http://moneymate.localhost"
