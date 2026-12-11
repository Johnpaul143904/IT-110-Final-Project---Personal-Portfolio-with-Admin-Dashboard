$ErrorActionPreference = "Stop"

$tempDir = "A:\php-temp"

New-Item -ItemType Directory -Force -Path $tempDir | Out-Null

$env:TEMP = $tempDir
$env:TMP = $tempDir

Write-Host "PHP temporary directory: $tempDir" -ForegroundColor Green

php artisan serve --no-reload