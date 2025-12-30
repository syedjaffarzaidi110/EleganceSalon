@echo off
setlocal

:: Configuration
set DB_USER=root
set DB_PASSWORD=
set DB_NAME=elegance_salon
set BACKUP_DIR=C:\Users\S&Z LAPTOP\Desktop\eproject\backups
set MYSQL_DUMP_PATH="C:\xampp\mysql\bin\mysqldump.exe"
set TIMESTAMP=%date:~10,4%-%date:~4,2%-%date:~7,2%_%time:~0,2%-%time:~3,2%-%time:~6,2%
set TIMESTAMP=%TIMESTAMP: =0%

:: Create backup directory if it doesn't exist
if not exist "%BACKUP_DIR%" mkdir "%BACKUP_DIR%"

:: Perform Backup
echo Backing up database %DB_NAME%...
%MYSQL_DUMP_PATH% -u%DB_USER% %DB_NAME% > "%BACKUP_DIR%\%DB_NAME%_%TIMESTAMP%.sql"

if %ERRORLEVEL% equ 0 (
    echo Backup successful! Saved to: %BACKUP_DIR%\%DB_NAME%_%TIMESTAMP%.sql
) else (
    echo Backup failed! Please check your credentials and paths.
)

:: Optional: Delete backups older than 30 days
forfiles /p "%BACKUP_DIR%" /m *.sql /d -30 /c "cmd /c del @path"

pause
