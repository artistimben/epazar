@echo off
echo ========================================
echo    SUNUCULARI DURDURMA
echo ========================================
echo.

echo PHP process'leri sonlandiriliyor...
taskkill /F /IM php.exe >nul 2>&1

if %errorlevel% equ 0 (
    echo.
    echo ========================================
    echo    TUM SUNUCULAR DURDURULDU!
    echo ========================================
) else (
    echo.
    echo ========================================
    echo    CALISAN PHP PROCESS BULUNAMADI
    echo ========================================
)

echo.
pause

