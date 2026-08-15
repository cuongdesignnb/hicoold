@echo off
echo ========================================
echo   HICO Docker Setup - Health Check
echo ========================================
echo.

echo 1. Checking container status...
docker-compose ps

echo.
echo 2. Testing MySQL connection...
docker exec hico-mysql-db mysql -u root -phico_root_password_2024 -e "SELECT 'MySQL connection OK' as status;"

echo.
echo 3. Testing web server...
echo Checking if port 8947 is accessible...
powershell -Command "try { Invoke-WebRequest -Uri 'http://localhost:8947' -TimeoutSec 5 -UseBasicParsing | Out-Null; Write-Host 'Web server is responding' -ForegroundColor Green } catch { Write-Host 'Web server connection failed' -ForegroundColor Red }"

echo.
echo 4. Testing PHPMyAdmin...
echo Checking if port 8948 is accessible...
powershell -Command "try { Invoke-WebRequest -Uri 'http://localhost:8948' -TimeoutSec 5 -UseBasicParsing | Out-Null; Write-Host 'PHPMyAdmin is responding' -ForegroundColor Green } catch { Write-Host 'PHPMyAdmin connection failed' -ForegroundColor Red }"

echo.
echo ========================================
echo   Access Information
echo ========================================
echo Website: http://localhost:8947
echo PHPMyAdmin: http://localhost:8948
echo.
echo Database Connection:
echo Host: localhost:3347
echo Database: hico_database  
echo Username: hico_user
echo Password: hico_password_2024
echo.
echo Root Password: hico_root_password_2024
echo ========================================

pause