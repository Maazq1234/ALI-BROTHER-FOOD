@echo off
setlocal EnableExtensions
title Ali Brother Foods - Stop website
set "PORT=8000"
echo.
echo  Stopping the Ali Brother Foods website server ...

rem 1) close the server window and everything it started
taskkill /FI "WINDOWTITLE eq Ali Brother Foods Server*" /T /F >nul 2>&1

rem 2) anything still listening on the port
for /f "tokens=5" %%p in ('netstat -ano ^| findstr /R /C:":%PORT% .*LISTENING"') do taskkill /PID %%p /T /F >nul 2>&1

timeout /t 1 /nobreak >nul
netstat -ano | findstr /R /C:":%PORT% .*LISTENING" >nul 2>&1
if errorlevel 1 (echo  The website server is stopped. Your data is untouched.) else (echo  Port %PORT% is still in use. Close the black "Ali Brother Foods Server" window by hand.)
echo.
pause
