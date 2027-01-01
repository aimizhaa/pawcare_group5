@echo off
setlocal
cd /d "%~dp0"
title PAWCARE - Laravel 13
echo PAWCARE - Laravel 13 - Fresh setup
echo Import database\pawcare.sql into phpMyAdmin before starting.

where php >nul 2>&1
if errorlevel 1 goto :php_error
php -r "exit(PHP_VERSION_ID >= 80300 ? 0 : 1);"
if errorlevel 1 goto :php_error
php -r "exit(extension_loaded('pdo_mysql') ? 0 : 1);"
if errorlevel 1 goto :mysql_extension
where composer >nul 2>&1
if errorlevel 1 goto :composer_error
if not exist ".env" copy ".env.example" ".env" >nul
if not exist "vendor\autoload.php" (
  echo Installing Laravel 13 and PDF dependencies. Internet required.
  call composer install --prefer-dist --no-interaction
  if errorlevel 1 goto :install_error
)
php artisan --version
if errorlevel 1 goto :setup_error
php artisan --version | findstr /C:"Laravel Framework 13." >nul
if errorlevel 1 goto :version_error

findstr /x /c:"APP_KEY=" ".env" >nul
if not errorlevel 1 (
  php artisan key:generate
  if errorlevel 1 goto :setup_error
)
php artisan optimize:clear
if errorlevel 1 goto :setup_error
php artisan migrate:status
if errorlevel 1 goto :db_error
echo Both migrations should be Ran. Visit http://127.0.0.1:8000
php artisan serve
goto :done

:php_error
echo PHP 8.3 or newer must be available in PATH. Run php -v in VS Code.
goto :done
:mysql_extension
echo Enable pdo_mysql in the PHP version used by your terminal.
goto :done
:composer_error
echo Composer was not found in PATH. Install Composer and reopen the terminal.
goto :done
:install_error
echo Composer install failed. Check your internet, PHP version and extensions.
goto :done
:version_error
echo This project must run Laravel 13.x. Do not copy the old vendor folder.
echo Run composer install in this fresh project folder.
goto :done
:setup_error
echo Laravel setup did not finish. See the error above and START-HERE.txt.
goto :done
:db_error
echo Import database\pawcare.sql and check the MySQL settings in .env.
:done
pause
endlocal
