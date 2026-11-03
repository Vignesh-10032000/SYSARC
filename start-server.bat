@echo off
echo ========================================================
echo   Starting Sysarc Infomatix Local Web Server
echo ========================================================
echo.
set DOC_ROOT=%~dp0Website Backup_29102026\sysarcinfo-29-Oct-2026\sysarcinfo\public_html\sysarc-html
echo Serving directory: %DOC_ROOT%
echo URL: http://localhost:8000/index.php
echo.
start http://localhost:8000/index.php
php -S 127.0.0.1:8000 -t "%DOC_ROOT%"
pause
