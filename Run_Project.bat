@echo off
setlocal enabledelayedexpansion

echo ===================================================
echo    VIRTUAL CLASSROOM - ROBUST STARTUP
echo ===================================================
echo.

:: Define folder paths
set "PROJECT_DIR=C:\Users\User\Downloads\Virtual-classroom-2-main\Virtual-classroom-2-main"
set "XAMPP_DIR=C:\xampp"
set "HTDOCS_DIR=%XAMPP_DIR%\htdocs\virtual_classroom"

:: Step 1: Copy files to XAMPP
echo [1/5] Syncing project files to server...
if not exist "%HTDOCS_DIR%" mkdir "%HTDOCS_DIR%"
xcopy /E /I /Y "%PROJECT_DIR%\*" "%HTDOCS_DIR%\" > nul
if errorlevel 1 (
    echo [ERROR] Could not copy files to %HTDOCS_DIR%
    echo Make sure XAMPP is installed in C:\xampp.
    pause
    exit /b
)

:: Step 2: Check for existing processes
echo [2/5] Checking for running services...
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo Apache is already running.
) else (
    echo Starting Apache...
    start /B "" "%XAMPP_DIR%\apache\bin\httpd.exe" -d "%XAMPP_DIR%\apache"
)

tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo MySQL is already running.
) else (
    echo Starting MySQL...
    start /B "" "%XAMPP_DIR%\mysql\bin\mysqld.exe" --defaults-file="%XAMPP_DIR%\mysql\bin\my.ini" --standalone
)

:: Step 3: Wait and Verify Ports
echo [3/5] Waiting for services to bind to ports (8s)...
timeout /t 8 /nobreak > nul

:: Step 4: Run DB Setup
echo [4/5] Initializing Database...
powershell -Command "try { $res = Invoke-WebRequest -Uri 'http://localhost/virtual_classroom/php/db_setup.php' -UseBasicParsing -TimeoutSec 10; echo $res.Content } catch { echo 'Database setup request failed. Ensure Apache is listening on port 80.' }"

:: Step 5: Open Browser
echo [5/5] Launching Application...
start http://localhost/virtual_classroom/index.php

echo.
echo ===================================================
echo SUCCESS! The project should now be open in your browser.
echo.
echo Log in with:
echo Email: john@example.com
echo Password: password123
echo ===================================================
echo.
echo NOTE: If you see 'ERR_CONNECTION_REFUSED', wait a few
echo more seconds and refresh the browser page.
echo.
pause
