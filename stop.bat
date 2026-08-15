@echo off
echo Stopping HICO containers...
docker-compose down

echo.
echo Containers stopped!
echo.
echo To remove all data (volumes), run:
echo docker-compose down -v
echo.
pause