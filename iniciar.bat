@echo off
setlocal
powershell.exe -NoLogo -NoProfile -ExecutionPolicy Bypass -File "%~dp0scripts\servidor-local.ps1" -Action Start -OpenBrowser -KeepAlive
exit /b %ERRORLEVEL%
