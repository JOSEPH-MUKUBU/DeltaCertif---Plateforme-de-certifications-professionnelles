$phpIniPath = "C:\Program Files\php\php.ini"
$extDir = "C:\Program Files\php\ext"
$dllUrl = "https://windows.php.net/downloads/releases/archives/php-8.2.10-nts-Win32-vs16-x64.zip" # Exemple URL, ajuster selon version PHP réelle

Write-Host "Vérification extension zip..."

# Vérifier si php_zip.dll existe
if (-not (Test-Path "$extDir\php_zip.dll")) {
    Write-Host "php_zip.dll manquant. Tentative de récupération..."
    # Ici, nous pourrions essayer de télécharger, mais c'est risqué sans connaître la version exacte.
    # On va plutôt tenter de copier une version existante si trouvée ailleurs ou avertir.
    Write-Error "Fichier php_zip.dll introuvable dans $extDir"
    exit 1
}

# Assurer que extension=zip est décommenté
$content = Get-Content $phpIniPath
$newContent = $content -replace "^;extension=zip", "extension=zip"
$newContent | Set-Content $phpIniPath

Write-Host "php.ini mis à jour. Vérification..."
php -m | Select-String "zip"
