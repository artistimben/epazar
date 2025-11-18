@echo off
echo ========================================
echo    TICARET MARKETPLACE SUNUCULARI
echo ========================================
echo.

echo [1/3] Laravel Development Server arka planda baslatiliyor...
powershell -WindowStyle Hidden -Command "Start-Process -FilePath 'php' -ArgumentList 'artisan','serve' -WindowStyle Hidden"

timeout /t 2 /nobreak >nul

echo [2/3] Queue Worker arka planda baslatiliyor...
powershell -WindowStyle Hidden -Command "Start-Process -FilePath 'php' -ArgumentList 'artisan','queue:work' -WindowStyle Hidden"

timeout /t 2 /nobreak >nul

echo [3/3] Scheduler arka planda baslatiliyor...
powershell -WindowStyle Hidden -Command "Start-Process -FilePath 'php' -ArgumentList 'artisan','schedule:work' -WindowStyle Hidden"

echo.
echo ========================================
echo    TUM SUNUCULAR ARKA PLANDA BASLATILDI!
echo ========================================
echo.
echo Calisan sunucular:
echo - Laravel Server (http://localhost:8000)
echo - Queue Worker
echo - Laravel Scheduler
echo.
echo Sunuculari durdurmak icin task manager'dan PHP process'lerini sonlandirin.
echo veya: taskkill /F /IM php.exe

