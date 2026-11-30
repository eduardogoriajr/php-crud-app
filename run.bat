@echo off
cd /d "%~dp0"

where php >nul 2>nul
if %errorlevel%==0 (
    set "PHP=php"
) else (
    set "PHP=C:\xampp\php\php.exe"
)

if /i not "%PHP%"=="php" if not exist "%PHP%" (
    echo PHP was not found. Install XAMPP, or add PHP to your PATH.
    pause
    exit /b 1
)

echo Starting the app at http://localhost:8000
echo Keep this window open while you use the app. Close it to stop.
start "" http://localhost:8000
"%PHP%" -S localhost:8000 -t public
pause
