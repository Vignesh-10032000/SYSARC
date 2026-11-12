@echo off
echo ========================================================
echo   Starting Sysarc Infomatix Local Web Server
echo ========================================================
echo.
powershell -NoProfile -File "%~dp0tools\start-preview.ps1"
pause
