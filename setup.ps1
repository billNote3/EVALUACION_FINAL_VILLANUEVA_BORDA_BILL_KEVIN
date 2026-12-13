# ============================================================
#  Respaldo Sur - Instalación automática (PowerShell)
#  Uso:  .\setup.ps1
#  Requisito: Docker Desktop abierto y en ejecución.
# ============================================================
$ErrorActionPreference = "Stop"

Write-Host "1/6 Construyendo la imagen de PHP + Composer..." -ForegroundColor Cyan
docker compose build

Write-Host "2/6 Creando el proyecto Laravel 12 en .\src (puede tardar unos minutos)..." -ForegroundColor Cyan
New-Item -ItemType Directory -Force -Path "src" | Out-Null
if (-not (Test-Path "src\artisan")) {
    docker compose run --rm --no-deps app composer create-project "laravel/laravel:^12.0" . --prefer-dist --no-interaction
}

Write-Host "3/6 Copiando los archivos de Respaldo Sur sobre Laravel..." -ForegroundColor Cyan
Copy-Item -Path "overlay\*" -Destination "src" -Recurse -Force

Write-Host "4/6 Generando la clave de la aplicación..." -ForegroundColor Cyan
docker compose run --rm app php artisan key:generate --force

Write-Host "5/6 Creando tablas y datos de demostración..." -ForegroundColor Cyan
docker compose run --rm app php artisan migrate:fresh --seed --force

Write-Host "6/6 Levantando la aplicación..." -ForegroundColor Cyan
docker compose up -d

Write-Host ""
Write-Host "Listo. Abre http://localhost:8000" -ForegroundColor Green
Write-Host "phpMyAdmin: http://localhost:8080  (servidor: db | usuario: respaldo | clave: respaldo123)"
Write-Host "Usuarios de prueba:"
Write-Host "  admin@respaldosur.pe  /  Admin12345   (administrador)"
Write-Host "  org@respaldosur.pe    /  Org12345     (organización)"
Write-Host "  vol@respaldosur.pe    /  Vol12345     (voluntario)"
