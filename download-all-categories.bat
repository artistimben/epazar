@echo off
echo ========================================
echo    KATEGORI RESIM INDIRME SISTEMI
echo    Toplam: 3836 Kategori
echo ========================================
echo.

set /a total=3836
set /a batch=100
set /a offset=0

:loop
if %offset% geq %total% goto done

echo.
echo [%offset%/%total%] Batch indiriliyor...
php artisan categories:download-images --limit=%batch% --offset=%offset%

set /a offset=%offset%+%batch%
goto loop

:done
echo.
echo ========================================
echo    TAMAMLANDI!
echo    Tum kategorilere resim eklendi!
echo ========================================
pause

