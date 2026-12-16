@echo off
setlocal
cd /d "%~dp0"
set PROJECT=lab8-api

echo ==============================================
echo   LAB 8 - Installation de l'API Laravel
echo ==============================================
echo.

where php >nul 2>nul
if errorlevel 1 goto nophp
where composer >nul 2>nul
if errorlevel 1 goto nocomposer

set /p DBUSER=Utilisateur MySQL [root] : 
if "%DBUSER%"=="" set DBUSER=root
set /p DBPASS=Mot de passe MySQL [laisser vide si aucun] : 
echo.

if exist "%PROJECT%\artisan" goto copyfiles
echo [1/5] Creation du projet Laravel, patientez...
call composer create-project --prefer-dist laravel/laravel %PROJECT%
if errorlevel 1 goto fail

:copyfiles
echo [2/5] Copie des fichiers du LAB 8...
xcopy /E /Y /I /Q "overlay" "%PROJECT%" >nul
if errorlevel 1 goto fail

echo [3/5] Configuration de .env et creation de la base MySQL...
php setup.php "%PROJECT%" "%DBUSER%" "%DBPASS%" lab8
if errorlevel 1 goto fail

cd "%PROJECT%"

echo [4/5] Activation du routage API...
call php artisan install:api --without-migration-prompt --no-interaction
if errorlevel 1 goto fail

echo [5/5] Migrations et donnees de test...
call php artisan config:clear
call php artisan migrate --seed --force
if errorlevel 1 goto fail

echo.
echo ==============================================
echo   Installation terminee !
echo   cd %PROJECT%
echo   php artisan serve
echo   puis testez : http://127.0.0.1:8000/api/products
echo ==============================================
pause
exit /b 0

:nophp
echo [ERREUR] PHP est introuvable. Voir README, section Prerequis.
pause
exit /b 1

:nocomposer
echo [ERREUR] Composer est introuvable. Voir README, section Prerequis.
pause
exit /b 1

:fail
echo.
echo [ERREUR] L'installation s'est arretee. Lisez le message ci-dessus et consultez la section Depannage du README.
pause
exit /b 1
