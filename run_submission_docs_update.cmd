@echo off
cd /d "%~dp0"
echo Updating four Markdown files in this Git repository...
echo.
set "PHP_EXE=C:\xampp\php\php.exe"
if not exist "%PHP_EXE%" (
  where php >nul 2>nul
  if errorlevel 1 (
    echo ERROR: Cannot locate PHP. Start XAMPP or install PHP CLI.
    pause
    exit /b 1
  )
  set "PHP_EXE=php"
)
"%PHP_EXE%" apply_submission_docs.php
echo.
pause
