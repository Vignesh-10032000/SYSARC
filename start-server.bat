@echo off
echo ========================================================
echo   Starting Sysarc Infomatix Local Web Server
echo ========================================================
echo.
set DOC_ROOT=%~dp0
echo Serving directory: %DOC_ROOT%
echo URL: http://localhost:8000/index.html
echo.
start http://localhost:8000/index.html
php -S 127.0.0.1:8000 -t "%DOC_ROOT%"
pause
