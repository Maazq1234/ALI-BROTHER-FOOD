@echo off
setlocal EnableExtensions
title Ali Brother Foods - Start website
cd /d "%~dp0"
set "PORT=8000"
set "LANIP="

echo.
echo  ==============================================
echo    ALI BROTHER FOODS - local website launcher
echo  ==============================================
echo.

rem ---- 1. sanity checks -------------------------------------------------
where php >nul 2>&1
if errorlevel 1 goto nophp
if not exist "artisan" goto noartisan
if not exist "vendor\autoload.php" goto novendor
if not exist ".env" goto noenv
findstr /i /b /c:"DB_CONNECTION=mysql" ".env" >nul 2>&1
if not errorlevel 1 goto wrongenv
findstr /i /b /c:"SESSION_SECURE_COOKIE=true" ".env" >nul 2>&1
if not errorlevel 1 echo  WARNING: .env has SESSION_SECURE_COOKIE=true. Login will not work over http. Set it to false.& echo.

rem ---- 2. find this laptop's Wi-Fi / LAN IPv4 address (never hardcoded) ----
for /f "usebackq delims=" %%i in (`powershell -NoProfile -Command "Get-NetIPConfiguration | Where-Object { $_.IPv4DefaultGateway -ne $null -and $_.NetAdapter.Status -eq 'Up' } | ForEach-Object { $_.IPv4Address.IPAddress } | Where-Object { $_ -notlike '169.254*' } | Select-Object -First 1"`) do set "LANIP=%%i"
if not defined LANIP for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /c:"IPv4"') do if not defined LANIP set "LANIP=%%a"
if defined LANIP set "LANIP=%LANIP: =%"

rem ---- 3. one-time Windows Firewall rule, limited to this Wi-Fi network only ----
netsh advfirewall firewall show rule name=AliBrotherFoodsLocal >nul 2>&1
if errorlevel 1 goto askfirewall
:afterfirewall

rem ---- 4. start the server, but never twice ----
netstat -ano | findstr /R /C:":%PORT% .*LISTENING" >nul 2>&1
if not errorlevel 1 goto alreadyrunning
echo  Starting the website server on port %PORT% ...
start "Ali Brother Foods Server" /min /d "%~dp0" cmd /k "php artisan serve --host=0.0.0.0 --port=%PORT%"

set /a TRIES=0
:waitloop
netstat -ano | findstr /R /C:":%PORT% .*LISTENING" >nul 2>&1
if not errorlevel 1 goto serverup
set /a TRIES+=1
if %TRIES% GEQ 30 goto failed
timeout /t 1 /nobreak >nul
goto waitloop

:alreadyrunning
echo  The website server is already running on port %PORT%. Not starting a second one.

:serverup
set "HERE=%~dp0"
set "HERE=%HERE:\=/%"

rem ---- 5. write the links file ----
> "%~dp0website-link.txt" (
  echo ALI BROTHER FOODS - local website links
  echo Updated: %DATE% %TIME%
  echo.
  echo On this laptop:
  echo   http://localhost:%PORT%
  echo   http://localhost:%PORT%/admin
  echo.
  if defined LANIP (
    echo On your phone, same Wi-Fi only:
    echo   http://%LANIP%:%PORT%
    echo   http://%LANIP%:%PORT%/admin
  ) else (
    echo No Wi-Fi/LAN address found. Connect the laptop to Wi-Fi and run Start-Website.bat again.
  )
  echo.
  echo Keep the black server window open while you use the site. Run Stop-Website.bat to stop it.
)

rem ---- 6. show the links clearly ----
echo.
echo  ----------------------------------------------
echo   ON THIS LAPTOP :  http://localhost:%PORT%
if defined LANIP echo   ON YOUR PHONE  :  http://%LANIP%:%PORT%
if defined LANIP echo   PHONE ADMIN    :  http://%LANIP%:%PORT%/admin
if not defined LANIP echo   No Wi-Fi address found. Connect to Wi-Fi and run this file again.
echo  ----------------------------------------------
echo   Phone and laptop must be on the SAME Wi-Fi.
echo   Links are also saved in website-link.txt
echo.

rem ---- 7. open the website and the link page on the laptop ----
start "" "http://localhost:%PORT%"
if defined LANIP start "" "file:///%HERE%Open-Website.html?ip=%LANIP%&port=%PORT%"
if not defined LANIP start "" "file:///%HERE%Open-Website.html?port=%PORT%"
echo  The server keeps running in the minimized window "Ali Brother Foods Server".
echo  Close it, or run Stop-Website.bat, when you are done.
echo.
pause
exit /b 0

:askfirewall
echo  Windows Firewall may block your phone from reaching the site.
echo  Allow it for this home Wi-Fi only ^(Private network, local subnet, port %PORT%^).
choice /c YN /m " Create the firewall rule now? Windows will ask for Administrator permission"
if errorlevel 2 goto afterfirewall
powershell -NoProfile -Command "Start-Process -Verb RunAs -Wait -FilePath netsh -ArgumentList 'advfirewall firewall add rule name=AliBrotherFoodsLocal dir=in action=allow protocol=TCP localport=%PORT% profile=private remoteip=localsubnet'"
netsh advfirewall firewall show rule name=AliBrotherFoodsLocal >nul 2>&1
if errorlevel 1 (echo  The rule was not created. Phone access may be blocked.) else (echo  Firewall rule created.)
echo.
goto afterfirewall

:failed
echo.
echo  The server did not start within 30 seconds.
echo  Look at the window "Ali Brother Foods Server" for the error message.
pause
exit /b 1

:nophp
echo  PHP was not found. Install PHP or add it to PATH, then run this file again.
pause
exit /b 1
:noartisan
echo  This file must be inside the Laravel project folder ^(the folder that contains "artisan"^).
pause
exit /b 1
:novendor
echo  The "vendor" folder is missing. Run:  composer install
pause
exit /b 1
:noenv
echo  The .env file is missing. Copy .env.example to .env first.
pause
exit /b 1
:wrongenv
echo  This folder's .env uses MySQL ^(DB_CONNECTION=mysql^). Your real website uses SQLite.
echo  You are probably in the wrong folder. Use the project that has DB_CONNECTION=sqlite.
pause
exit /b 1
