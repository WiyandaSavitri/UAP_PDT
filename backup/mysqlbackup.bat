@echo off
setlocal enabledelayedexpansion

set "backupDir=D:\apps\laragon\www\KosCare\backup\hasil_backup"
set "mysqlDir=D:\apps\laragon\bin\mysql\mysql-8.0.30-winx64\bin"

for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyy-MM-dd_HH-mm"') do set timestamp=%%i

"%mysqlDir%\mysqldump" -u root db_koscare --routines --triggers --events > "%backupDir%\backup_%timestamp%.sql"

echo.
echo Backup database selesai.
echo File backup tersimpan di:
echo %backupDir%\backup_%timestamp%.sql
echo.

endlocal
pause