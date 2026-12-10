@echo off
title MoneyMate
cd /d "%~dp0"

rem Inherited MSYS/Git Bash shells can hand over a rewritten SESSION_PATH; let .env supply it.
set "SESSION_PATH="

rem Open the MoneyMate dev server, starting it first if its port is not already listening.
rem Use a dedicated port so another local project listening on 8000 is never reused.
set "MM_PORT=8124"
set "MM_URL=http://127.0.0.1:%MM_PORT%"
set "PHP_EXE=C:\laragon\bin\php\php-8.5.13-Win32-vs17-x64\php.exe"
if not exist "%PHP_EXE%" set "PHP_EXE=php"

netstat -ano | findstr /r /c:":%MM_PORT% .*LISTENING" >nul
if %errorlevel%==0 goto open

start "MoneyMate server" /min cmd /c ""%PHP_EXE%" artisan serve --host=127.0.0.1 --port=%MM_PORT%"

rem Wait up to 15 seconds for the server to accept connections before opening the browser.
for /l %%i in (1,1,15) do (
    timeout /t 1 /nobreak >nul
    netstat -ano | findstr /r /c:":%MM_PORT% .*LISTENING" >nul && goto open
)

:open
start "" "%MM_URL%"
