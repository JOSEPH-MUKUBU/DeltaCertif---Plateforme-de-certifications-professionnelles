@echo off
echo ===================================================
echo   Installation Automatique DeltaCertif
echo ===================================================

echo 1. Verification de l'extension ZIP...
php -m | findstr zip
if %errorlevel% neq 0 (
    echo [ERREUR] L'extension zip n'est pas activee dans php.ini.
    echo Veuillez editer C:\Program Files\php\php.ini et decommentez extension=zip
    pause
    exit /b
)

echo.
echo 2. Installation des dependances Composer...
set CURL_CA_BUNDLE=
set COMPOSER_ALLOW_SUPERUSER=1
call composer install --no-interaction --optimize-autoloader
if %errorlevel% neq 0 (
    echo [ERREUR] Echec de l'installation Composer.
    echo Essaie avec --ignore-platform-req=ext-zip...
    call composer install --ignore-platform-req=ext-zip --no-interaction
)

echo.
echo 3. Installation des dependances NPM...
call npm install
call npm run build

echo.
echo ===================================================
echo   Installation terminee !
echo   Lancement du serveur...
echo ===================================================
symfony serve
pause
