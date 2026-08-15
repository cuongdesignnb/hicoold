@echo off
echo ========================================
echo   HICO PHP Website - Docker Setup
echo ========================================
echo.

echo Checking Docker...
docker --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Docker not found! Please install Docker Desktop.
    pause
    exit /b 1
)

echo Docker found!
echo.

echo Building and starting containers...
docker-compose up -d --build

if %errorlevel% neq 0 (
    echo ERROR: Failed to start containers!
    pause
    exit /b 1
)

echo.
echo ========================================
echo   SUCCESS! Containers are running
echo ========================================
echo.
echo Website: http://localhost:8947
echo PHPMyAdmin: http://localhost:8948
echo MySQL: localhost:3347
echo.
echo Database Info:
echo - Database: hico_database
echo - Username: hico_user  
echo - Password: hico_password_2024
echo.
echo Press any key to view logs...
pause >nul

docker-compose logs -f